@if ($bookedServices->isEmpty())
    <p class="hotel-muted-copy">К этому бронированию пока не добавлены услуги.</p>
@else
    @php
        $hasCheckInStarted = $booking->hasCheckInStarted();
    @endphp
    <p class="hotel-muted-copy">Отмена услуг и смена питания доступны только до даты заезда.</p>
    <div class="service-orders__scroll">
        <table class="service-orders__table">
            <thead>
                <tr>
                    <th scope="col">Заказ</th>
                    <th scope="col">Услуга</th>
                    <th scope="col">Дата заказа</th>
                    <th scope="col">Количество</th>
                    <th scope="col">Цена за единицу</th>
                    <th scope="col">Стоимость</th>
                    <th scope="col">Платёж</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookedServices as $bookedService)
                    <tr>
                        <th scope="row">№{{ $bookedService->id }}</th>
                        <td>{{ $bookedService->service->name }}</td>
                        <td>{{ $bookedService->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>{{ $bookedService->quantity }}</td>
                        <td>{{ number_format((float) $bookedService->price_per_unit, 2, ',', ' ') }}</td>
                        <td>{{ number_format((float) $bookedService->price_per_unit * $bookedService->quantity, 2, ',', ' ') }}</td>
                        <td>
                            @if (auth()->user()->hasRole('admin'))
                                <a class="admin-link" href="{{ route('payments.show', $bookedService->payment_id) }}">№{{ $bookedService->payment_id }}</a>
                            @else
                                №{{ $bookedService->payment_id }}
                            @endif
                            @if ($bookedService->payment->status === \App\Enums\PaymentStatus::refunded)
                                <span class="hotel-badge hotel-badge--muted">Возвращён</span>
                            @endif
                        </td>
                        <td>
                            @if ($bookedService->status === \App\Enums\BookedServiceStatus::confirmed)
                                <span class="hotel-badge">Оформлено</span>
                            @else
                                <span class="hotel-badge hotel-badge--muted">Отменено</span>
                            @endif
                        </td>
                        <td>
                            @if ($bookedService->status === \App\Enums\BookedServiceStatus::confirmed && !$hasCheckInStarted)
                                <div class="service-order-actions">
                                    @if ($bookedService->service->isMealPlan() && $booking->status === \App\Enums\BookingStatus::confirmed)
                                        <a class="hotel-button hotel-button--secondary" href="{{ route('services.mealPlan.edit', $bookedService->id) }}">Изменить питание</a>
                                    @endif
                                    <form method="POST" action="{{ route('services.cancel', $bookedService->id) }}" onsubmit="return confirm('Отменить этот заказ услуги и вернуть платёж?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="hotel-button hotel-button--danger" type="submit">Отменить</button>
                                    </form>
                                </div>
                            @elseif ($bookedService->status === \App\Enums\BookedServiceStatus::confirmed)
                                <span class="hotel-muted-copy">Дата заезда уже наступила</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
