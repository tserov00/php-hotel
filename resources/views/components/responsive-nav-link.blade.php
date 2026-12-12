@props(['active' => false])

<a {{ $attributes->class([
    'block w-full border-l-4 py-2 ps-3 pe-4 text-start text-base font-medium transition-colors focus:outline-none',
    'border-indigo-400 bg-indigo-50 text-indigo-700 focus:border-indigo-700 focus:bg-indigo-100 focus:text-indigo-800 dark:border-indigo-600 dark:bg-indigo-900/50 dark:text-indigo-300 dark:focus:border-indigo-300 dark:focus:bg-indigo-900 dark:focus:text-indigo-200' => $active,
    'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-100 hover:text-gray-800 focus:border-gray-300 focus:bg-gray-100 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:bg-gray-700 dark:hover:text-gray-200 dark:focus:bg-gray-700' => ! $active,
]) }}>
    {{ $slot }}
</a>
