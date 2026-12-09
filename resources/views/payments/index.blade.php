<x-admin-layout title="Платежи" section="payments" description="История оплат проживания и услуг">
    @if ($payments->isEmpty())
        <x-admin-empty title="Платежей пока нет" description="Платежи появятся после успешной оплаты бронирований и услуг." />
    @else
        <div class="hotel-panel admin-table-scroll">
            <table class="admin-table">
                <caption>Всего платежей: {{ $payments->count() }}</caption>
                <thead><tr><th scope="col">Платёж</th><th scope="col">Дата и время</th><th scope="col">Сумма</th><th scope="col">Способ оплаты</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td><a class="admin-link" href="{{ route('payments.show', $payment->id) }}">#{{ $payment->id }}</a></td>
                            <td class="admin-nowrap">{{ $payment->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td class="admin-table__primary admin-nowrap">{{ number_format((float) $payment->amount, 2, ',', ' ') }}</td>
                            <td><span class="hotel-badge hotel-badge--muted admin-badge">{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</span></td>
                            <td><span class="hotel-badge admin-badge {{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'hotel-badge--muted' : '' }}">{{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'Возвращён' : 'Подтверждён' }}</span></td>
                            <td><a class="hotel-button hotel-button--secondary admin-button--small" href="{{ route('payments.show', $payment->id) }}">Открыть</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
