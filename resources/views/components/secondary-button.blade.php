<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-md border px-4 py-2 text-xs font-semibold uppercase tracking-widest transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 border-gray-300 bg-white text-gray-600 shadow-sm hover:bg-gray-100 disabled:opacity-25 dark:border-gray-500 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700']) }}>
    {{ $slot }}
</button>
