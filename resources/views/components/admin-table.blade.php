@props(['emptyMessage' => null])

<div data-admin-table>
    <div class="flex flex-col gap-3 border-b border-gray-200 p-5 dark:border-gray-700 sm:flex-row sm:items-end sm:justify-between">
        <label class="block w-full sm:max-w-md">
            <span class="block text-sm font-medium text-gray-700 dark:text-gray-200">Поиск по таблице</span>
            <input
                type="search"
                placeholder="Введите текст для поиска"
                autocomplete="off"
                data-admin-search
                @disabled($emptyMessage)
                class="mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm focus:border-indigo-600 focus:ring-indigo-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
        </label>
        {{ $filters ?? '' }}
        <p class="text-sm text-gray-600 dark:text-gray-300 sm:ml-auto" role="status" data-admin-search-count></p>
    </div>

    @if ($emptyMessage)
        <p class="p-6 text-center text-sm text-gray-600 dark:text-gray-300">{{ $emptyMessage }}</p>
    @else
        <div class="overflow-x-auto">
            <table {{ $attributes->class([
                'w-full border-collapse text-left text-sm text-gray-900 dark:text-gray-50',
                '[&_caption]:border-b [&_caption]:border-gray-200 [&_caption]:px-6 [&_caption]:py-5 [&_caption]:text-left [&_caption]:text-gray-600',
                'dark:[&_caption]:border-gray-700 dark:[&_caption]:text-gray-300',
                '[&_th]:whitespace-nowrap [&_th]:bg-gray-100 [&_th]:p-3.5 [&_th]:text-xs [&_th]:font-semibold [&_th]:tracking-wide [&_th]:text-gray-600',
                'dark:[&_th]:bg-gray-900 dark:[&_th]:text-gray-300 sm:[&_th]:px-5 sm:[&_th]:py-4',
                '[&_td]:border-t [&_td]:border-gray-200 [&_td]:p-3.5 [&_td]:align-middle',
                'dark:[&_td]:border-gray-700 sm:[&_td]:px-5 sm:[&_td]:py-4',
                '[&_tbody_tr:hover]:bg-gray-100 dark:[&_tbody_tr:hover]:bg-gray-900',
            ]) }}>
                {{ $slot }}
            </table>
        </div>
    @endif

    <p class="p-6 text-center text-sm text-gray-600 dark:text-gray-300" data-admin-search-empty hidden>
        Ничего не найдено. Попробуйте изменить поисковый запрос.
    </p>
</div>
