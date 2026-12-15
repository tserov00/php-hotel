@props(['title', 'submitLabel', 'cancelUrl'])

<section class="min-w-0 overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
    <h2 class="mb-6 text-xl font-semibold text-gray-900 dark:text-gray-50">{{ $title }}</h2>
    <form {{ $attributes }} class="grid max-w-[52rem] grid-cols-1 gap-6 sm:grid-cols-2
        [&_label]:block [&_label]:text-sm [&_label]:font-medium [&_label]:text-gray-700 dark:[&_label]:text-gray-200">
        {{ $slot }}
        <div class="col-span-full mt-7 flex flex-wrap gap-2.5 border-t border-gray-200 pt-6 dark:border-gray-700">
            <button type="submit" wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                           border-transparent bg-indigo-600 text-white hover:bg-indigo-700">{{ $submitLabel }}</button>
            <a href="{{ $cancelUrl }}"
               class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                      border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Отмена</a>
        </div>
    </form>
</section>
