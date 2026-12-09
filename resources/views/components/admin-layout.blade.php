@props(['title', 'section', 'description' => null])

<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header">
            <div>
                <p class="hotel-eyebrow">Администрирование</p>
                <h1 class="hotel-page-title">{{ $title }}</h1>
                @if ($description)
                    <p class="hotel-muted-copy">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="hotel-page-header__actions">{{ $actions }}</div>
            @endisset
        </div>
    </x-slot>

    <section class="hotel-page">
        <div class="hotel-container hotel-container--wide admin-page">
            <nav class="admin-tabs" aria-label="Разделы администрирования">
                @foreach (['bookings' => 'Бронирования', 'payments' => 'Платежи', 'rooms' => 'Комнаты', 'roomTypes' => 'Типы комнат', 'users' => 'Пользователи'] as $key => $label)
                    <a href="{{ route($key.'.index') }}" class="admin-tabs__link {{ $section === $key ? 'admin-tabs__link--active' : '' }}" @if ($section === $key) aria-current="page" @endif wire:navigate>{{ $label }}</a>
                @endforeach
            </nav>

            <x-admin-notices />

            {{ $slot }}
        </div>
    </section>
</x-app-layout>
