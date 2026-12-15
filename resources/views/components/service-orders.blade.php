@props(['booking', 'bookedServices', 'adminView' => false])

@if ($bookedServices->isEmpty())
    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">К этому бронированию пока не добавлены услуги.</p>
@else
    @php
        $hasCheckInStarted = $booking->hasCheckInStarted();
    @endphp
    @unless ($booking->trashed())
    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Отмена услуг и смена питания доступны только до даты заезда.</p>
    @endunless
    <div class="mt-4 overflow-x-auto">
        <table class="
            w-full border-collapse text-left text-sm text-gray-900 dark:text-gray-50 [&_th]:border-b
            [&_th]:border-gray-200 [&_th]:px-3 [&_th]:py-4 dark:[&_th]:border-gray-700 [&_td]:whitespace-nowrap
            [&_td]:border-b [&_td]:border-gray-200 [&_td]:px-3 [&_td]:py-4 dark:[&_td]:border-gray-700
            [&_thead_th]:text-xs [&_thead_th]:font-medium [&_thead_th]:text-gray-500
            dark:[&_thead_th]:text-gray-400 [&_tbody_th]:min-w-40 [&_tbody_th]:font-semibold
            [&_tr:last-child_td]:border-0 [&_tr:last-child_th]:border-0
        ">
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
                    <tr wire:key="order-{{ $bookedService->id }}">
                        <th scope="row">№{{ $bookedService->id }}
                            @if ($bookedService->trashed()) <span class="block text-xs text-gray-500">В архиве</span> @endif
                        </th>
                        <td>{{ $bookedService->service->name }}</td>
                        <td>{{ $bookedService->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>{{ $bookedService->quantity }}</td>
                        <td>{{ number_format((float) $bookedService->price_per_unit, 2, ',', ' ') }}</td>
                        <td>{{ number_format((float) $bookedService->price_per_unit * $bookedService->quantity, 2, ',', ' ') }}</td>
                        <td>
                            @if (auth()->user()->hasRole('admin'))
                                <a class="
                                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                                " href="{{ route('payments.show', $bookedService->payment_id) }}">№{{ $bookedService->payment_id }}</a>
                            @else
                                №{{ $bookedService->payment_id }}
                            @endif
                            @if ($bookedService->payment?->status === \App\Enums\PaymentStatus::refunded)
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Возвращён</span>
                            @endif
                        </td>
                        <td>
                            @if ($bookedService->status === \App\Enums\BookedServiceStatus::confirmed)
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-green-50 text-green-700">Оформлено</span>
                            @else
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Отменено</span>
                            @endif
                        </td>
                        <td>
                            @if (!$booking->trashed() && !$bookedService->trashed() && $bookedService->status === \App\Enums\BookedServiceStatus::confirmed && !$hasCheckInStarted)
                                <div class="flex flex-wrap gap-2">
                                    @if ($bookedService->service->isMealPlan() && $booking->status === \App\Enums\BookingStatus::confirmed)
                                        <a href="{{ route('services.mealPlan.edit', $bookedService->id) }}"
                                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Изменить питание</a>
                                    @endif
                                    <button type="button" wire:click="cancelService({{ $bookedService->id }})"
                                            wire:confirm="Отменить этот заказ услуги и вернуть платёж?"
                                            class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                                                   border-transparent bg-red-600 text-white hover:bg-red-700">Отменить</button>
                                </div>
                            @elseif (!$booking->trashed() && !$bookedService->trashed() && $bookedService->status === \App\Enums\BookedServiceStatus::confirmed)
                                <span class="mt-1 text-sm text-gray-600 dark:text-gray-300">Дата заезда уже наступила</span>
                            @else
                                —
                            @endif
                            @if ($adminView && !$booking->trashed() && !$bookedService->trashed())
                                <button type="button" wire:click="archiveService({{ $bookedService->id }})"
                                        wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                                        class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                               border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
