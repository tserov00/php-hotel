@props(['title', 'description' => null])

<div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm px-6 py-14 text-center">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">{{ $title }}</h2>
    @if ($description)
        <p class="mx-auto mt-2 max-w-lg text-sm text-gray-600 dark:text-gray-300">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
