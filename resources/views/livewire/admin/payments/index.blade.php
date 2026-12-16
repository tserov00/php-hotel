<x-admin-layout title="Платежи" section="payments" :archive="$archive" description="История оплат проживания и услуг">
    @unless ($archive)
        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div>
                <h2 class="text-lg font-semibold">Сумма подтверждённых платежей</h2>
            </div>
            <dl class="flex flex-wrap gap-x-10 gap-y-3" aria-live="polite">
                <div>
                    <dt class="text-sm text-gray-600 dark:text-gray-300">За всё время</dt>
                    <dd class="text-2xl font-bold tabular-nums text-indigo-600 dark:text-indigo-400">
                        {{ number_format($totalAmount, 2, ',', ' ') }} ₽
                    </dd>
                </div>
                @if ($monthlyAmount !== null)
                    <div>
                        <dt class="text-sm text-gray-600 dark:text-gray-300">{{ $months[$month] }}</dt>
                        <dd class="text-2xl font-bold tabular-nums text-indigo-600 dark:text-indigo-400">
                            {{ number_format($monthlyAmount, 2, ',', ' ') }} ₽
                        </dd>
                    </div>
                @endif
            </dl>
            <div class="flex flex-wrap items-center gap-3">
                <label for="payment-month" class="text-sm font-medium">Период</label>
                <select id="payment-month" wire:model.live="month"
                    class="min-h-11 rounded-xl border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-600 focus:ring-indigo-600 dark:border-gray-600 dark:bg-gray-700">
                    <option value="">За всё время</option>
                    @foreach ($months as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @if ($monthlyAmount !== null)
                    <button type="button" wire:click="$set('month', '')"
                        class="min-h-11 rounded-xl border border-gray-300 px-4 py-2 text-sm font-semibold text-indigo-600 hover:bg-gray-50 dark:border-gray-600 dark:text-indigo-400 dark:hover:bg-gray-700">
                        За всё время
                    </button>
                @endif
            </div>
        </section>
    @endunless

    <x-admin-table :records="$payments" :archive="$archive" :filter-key="$archive ? '' : $month"
        :empty-title="$monthlyAmount !== null ? 'За этот месяц платежей нет' : null">
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего платежей: {{ $payments->total() }}</caption>
        <thead><tr><th scope="col">Платёж</th><th scope="col">Дата и время</th><th scope="col">Сумма</th><th scope="col">Способ оплаты</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr wire:key="row-{{ $payment->id }}">
                    <td><a class="
                        font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                        focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                    " href="{{ route('payments.show', $payment->id) }}">#{{ $payment->id }}</a></td>
                    <td class="whitespace-nowrap">{{ $payment->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                    <td class="font-semibold whitespace-nowrap">{{ number_format((float) $payment->amount, 2, ',', ' ') }}</td>
                    <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 inline-flex whitespace-nowrap">{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</span></td>
                    <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' : 'bg-green-50 text-green-700' }}">{{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'Возвращён' : 'Подтверждён' }}</span></td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('payments.show', $payment->id) }}"
                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @if (!$payment->trashed())
                            <button type="button" wire:click="archiveRecord({{ $payment->id }})"
                                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
                        @endif
                    </div></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin-table>
</x-admin-layout>
