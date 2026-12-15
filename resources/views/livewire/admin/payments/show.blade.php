<x-admin-layout :title="'Платёж №'.$payment->id" section="payments" description="Информация об оплате">
    <x-slot name="actions">
        <a href="{{ route('payments.index', $payment->trashed() ? ['archive' => 1] : []) }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Все платежи</a>
        @if (!$payment->trashed())
            <button type="button" wire:click="archiveRecord({{ $payment->id }})"
                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
        @endif
    </x-slot>
    <x-archive-notice :record="$payment" />

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Детали платежа</h2><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 inline-flex whitespace-nowrap">{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</span></div>
        <dl class="
            grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-[0.8125rem] [&_dt]:text-gray-600
            dark:[&_dt]:text-gray-300 [&_dd]:text-base [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]
            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
        ">
            <div><dt>Сумма</dt><dd>{{ number_format((float) $payment->amount, 2, ',', ' ') }}</dd></div>
            <div><dt>Способ оплаты</dt><dd>{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Банковская карта' : 'Наличные' }}</dd></div>
            <div><dt>Статус</dt><dd><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' : 'bg-green-50 text-green-700' }}">{{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'Возвращён' : 'Подтверждён' }}</span></dd></div>
            <div><dt>Дата платежа</dt><dd>{{ $payment->created_at?->format('d.m.Y') ?? '—' }}</dd></div>
            <div><dt>Время</dt><dd>{{ $payment->created_at?->format('H:i') ?? '—' }}</dd></div>
        </dl>
    </section>
</x-admin-layout>
