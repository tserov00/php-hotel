<x-admin-layout :title="'Платёж №'.$payment->id" section="payments" description="Информация об оплате">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('payments.index') }}">Все платежи</a></x-slot>
    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Детали платежа</h2><span class="hotel-badge hotel-badge--muted admin-badge">{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</span></div>
        <dl class="admin-details">
            <div><dt>Сумма</dt><dd>{{ number_format((float) $payment->amount, 2, ',', ' ') }}</dd></div>
            <div><dt>Способ оплаты</dt><dd>{{ $payment->method === \App\Enums\PaymentMethod::card ? 'Банковская карта' : 'Наличные' }}</dd></div>
            <div><dt>Статус</dt><dd><span class="hotel-badge {{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'hotel-badge--muted' : '' }}">{{ $payment->status === \App\Enums\PaymentStatus::refunded ? 'Возвращён' : 'Подтверждён' }}</span></dd></div>
            <div><dt>Дата платежа</dt><dd>{{ $payment->created_at?->format('d.m.Y') ?? '—' }}</dd></div>
            <div><dt>Время</dt><dd>{{ $payment->created_at?->format('H:i') ?? '—' }}</dd></div>
        </dl>
    </section>
</x-admin-layout>
