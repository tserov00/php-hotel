<?php

namespace App\Services;

use App\Enums\BookedServiceStatus;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\RoomType;
use App\Models\Service;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class AnalyticsService
{
    public function getReport(?string $month): array
    {
        $roomTypes = $this->getRoomTypeStats($month);
        $services = $this->getServiceStats($month);

        return [
            'roomTypes' => $roomTypes,
            'services' => $services,
            'summary' => $this->getSummary($roomTypes, $services),
        ];
    }

    private function confirmedPayments(?string $month): Builder
    {
        $payments = Payment::where('payments.status', PaymentStatus::confirm);

        if ($month) {
            $start = CarbonImmutable::createFromFormat('!Y-m', $month, 'UTC');
            $payments->where('payments.created_at', '>=', $start)
                ->where('payments.created_at', '<', $start->addMonth());
        }

        return $payments->selectRaw('COUNT(*) AS orders_count, SUM(ROUND(payments.amount * 100)) AS revenue_kopecks');
    }

    private function getRoomTypeStats(?string $month): Collection
    {
        $sales = $this->confirmedPayments($month)
            ->join('bookings', 'bookings.payment_id', '=', 'payments.id')
            ->join('rooms', 'rooms.id', '=', 'bookings.room_id')
            ->where('bookings.status', BookingStatus::confirmed)
            ->whereNull('bookings.deleted_at')
            ->whereNull('rooms.deleted_at')
            ->addSelect('rooms.room_type_id')
            ->groupBy('rooms.room_type_id');

        return RoomType::query()
            ->leftJoinSub($sales, 'sales', 'sales.room_type_id', '=', 'room_types.id')
            ->select('room_types.id', 'room_types.name')
            ->selectRaw('COALESCE(sales.orders_count, 0) AS orders_count, COALESCE(sales.revenue_kopecks, 0) AS revenue_kopecks')
            ->orderByDesc('revenue_kopecks')
            ->orderBy('room_types.name')
            ->get();
    }

    private function getServiceStats(?string $month): Collection
    {
        $sales = $this->confirmedPayments($month)
            ->join('booked_services', 'booked_services.payment_id', '=', 'payments.id')
            ->join('bookings', 'bookings.id', '=', 'booked_services.booking_id')
            ->where('booked_services.status', BookedServiceStatus::confirmed)
            ->where('bookings.status', BookingStatus::confirmed)
            ->whereNull('booked_services.deleted_at')
            ->whereNull('bookings.deleted_at')
            ->addSelect('booked_services.service_id')
            ->groupBy('booked_services.service_id');

        return Service::query()
            ->leftJoinSub($sales, 'sales', 'sales.service_id', '=', 'services.id')
            ->select('services.id', 'services.name')
            ->selectRaw('COALESCE(sales.orders_count, 0) AS orders_count, COALESCE(sales.revenue_kopecks, 0) AS revenue_kopecks')
            ->orderByDesc('revenue_kopecks')
            ->orderBy('services.name')
            ->get();
    }

    private function getSummary(Collection $roomTypes, Collection $services): array
    {
        $bookingCount = $roomTypes->sum('orders_count');
        $bookingRevenue = BigDecimal::ofUnscaledValue((int) $roomTypes->sum('revenue_kopecks'), 2);
        $serviceRevenue = BigDecimal::ofUnscaledValue((int) $services->sum('revenue_kopecks'), 2);
        $average = BigDecimal::zero();

        if ($bookingCount > 0) {
            $average = $bookingRevenue->dividedBy($bookingCount, 2, RoundingMode::HalfUp);
        }

        return [
            'totalRevenue' => (string) $bookingRevenue->plus($serviceRevenue),
            'bookingRevenue' => (string) $bookingRevenue,
            'serviceRevenue' => (string) $serviceRevenue,
            'bookingCount' => $bookingCount,
            'averageBooking' => (string) $average,
            'serviceCount' => $services->sum('orders_count'),
        ];
    }
}
