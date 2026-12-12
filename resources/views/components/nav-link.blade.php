@props(['active' => false])

<a {{ $attributes->class([
    'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium leading-5 transition-colors focus:outline-none',
    'border-indigo-400 text-gray-900 focus:border-indigo-700 dark:border-indigo-600 dark:text-gray-100' => $active,
    'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-600 focus:border-gray-300 focus:text-gray-600 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:text-gray-300' => ! $active,
]) }}>
    {{ $slot }}
</a>
