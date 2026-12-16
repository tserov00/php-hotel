@props(['title', 'section', 'description' => null, 'archive' => null])

<x-page>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Администрирование</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">{{ $title }}</h1>
                @if ($description)
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap gap-3">{{ $actions }}</div>
            @endisset
        </div>
    </x-slot>

    <section class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-7xl grid min-w-0 gap-6 text-gray-900 dark:text-gray-50 [&>[role=status]]:m-0 [&>[role=alert]]:m-0">
            <nav class="flex gap-2 overflow-x-auto rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-2" aria-label="Разделы администрирования">
                @foreach (['bookings' => 'Бронирования', 'payments' => 'Платежи', 'analytics' => 'Аналитика', 'adminServices' => 'Услуги', 'rooms' => 'Комнаты', 'roomTypes' => 'Типы комнат', 'users' => 'Пользователи'] as $key => $label)
                    <a href="{{ route($key.'.index') }}" class="shrink-0 rounded-lg px-4 py-3 text-sm font-medium no-underline transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 {{ $section === $key ? 'bg-indigo-600 text-white hover:bg-indigo-600 hover:text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-gray-50' }}" @if ($section === $key) aria-current="page" @endif wire:navigate>{{ $label }}</a>
                @endforeach
            </nav>

            @if ($archive !== null)
                <nav class="flex gap-3" aria-label="Активные записи и архив">
                    @foreach ([0 => 'Активные', 1 => 'Архив'] as $value => $label)
                        <a href="{{ route($section.'.index', $value ? ['archive' => 1] : []) }}"
                           class="rounded-xl border px-4 py-2.5 text-sm font-semibold
                                  {{ (int) $archive === $value
                                      ? 'border-transparent bg-indigo-600 text-white hover:bg-indigo-700'
                                      : 'border-gray-300 bg-white hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:hover:bg-gray-700' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <x-admin-notices />

            {{ $slot }}
        </div>
    </section>
</x-page>
