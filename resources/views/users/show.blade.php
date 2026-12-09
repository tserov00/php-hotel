<x-admin-layout :title="$user->name" section="users" :description="'Пользователь №'.$user->id">
    <x-slot name="actions">
        <a class="hotel-button hotel-button--secondary" href="{{ route('users.index') }}">Все пользователи</a>
        <a class="hotel-button" href="{{ route('users.edit', $user->id) }}">Изменить имя</a>
    </x-slot>

    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading">
            <h2 class="hotel-section-title">Данные пользователя</h2>
            <span class="hotel-badge admin-badge {{ $user->hasRole('admin') ? 'admin-badge--accent' : 'hotel-badge--muted' }}">{{ $user->getRoleNames()->implode(', ') ?: 'Без роли' }}</span>
        </div>
        <dl class="admin-details">
            <div><dt>Имя</dt><dd>{{ $user->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            <div><dt>Телефон</dt><dd>{{ $user->phone ?? 'Не указан' }}</dd></div>
            <div><dt>Дата регистрации</dt><dd>{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</dd></div>
        </dl>
    </section>
</x-admin-layout>
