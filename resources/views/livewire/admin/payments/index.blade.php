<x-admin-layout title="Платежи" section="payments" :archive="$archive" description="История оплат проживания и услуг">
    <x-slot name="actions">
        @unless ($archive)
            <label class="text-sm font-medium">
                Месяц оплаты
                <select wire:model.live="month"
                        class="mt-1 block min-h-11 rounded-xl border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-600 focus:ring-indigo-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">За всё время</option>
                    @foreach ($months as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        @endunless
    </x-slot>

    <x-admin-table :records="$payments" :archive="$archive" :filter-key="$archive ? '' : $month"
        :empty-title="isset($months[$month]) ? 'За этот месяц платежей нет' : null">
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
