<x-admin-layout title="Платежи" section="payments" :archive="$archive" description="История оплат проживания и услуг">
    @unless ($archive)
        <section class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-gray-700 dark:bg-gray-800">
            <div>
                <h2 class="text-lg font-semibold">Сумма подтверждённых платежей</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">За всё время, без архива и возвратов</p>
            </div>
            <p class="text-2xl font-bold tabular-nums text-indigo-600 dark:text-indigo-400">
                {{ number_format($totalAmount, 2, ',', ' ') }} ₽
            </p>
        </section>
    @endunless

    @if ($payments->isEmpty())
        <x-admin-empty :title="$archive ? 'Архив пуст' : 'Записей пока нет'" description="" />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table>
                <caption>{{ $archive ? 'Архив · ' : '' }}Всего платежей: {{ $payments->total() }}</caption>
                <thead><tr><th scope="col">Платёж</th><th scope="col">Дата и время</th><th scope="col">Сумма</th><th scope="col">Способ оплаты</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td><a class="
                                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                            " href="{{ route('payments.show', $payment->id) }}">#{{ $payment->id }}</a></td>
                            <td class="whitespace-nowrap">{{ $payment->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td class="font-semibold whitespace-nowrap">{{ number_format((float) $payment->amount, 2, ',', ' ') }}</td>
                            <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 inline-flex whitespace-nowrap">{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</span></td>
                            <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' : 'bg-green-50 text-green-700' }}">{{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'Возвращён' : 'Подтверждён' }}</span></td>
                            <td><div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0">
                                <x-button size="sm" variant="secondary" href="{{ route('payments.show', $payment->id) }}">Открыть</x-button>
                                <x-archive-button :record="$payment" :action="route('payments.destroy', $payment->id)" />
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin-table>
        </div>
        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    @endif
</x-admin-layout>
