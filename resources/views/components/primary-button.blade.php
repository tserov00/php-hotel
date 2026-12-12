<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-md border px-4 py-2 text-xs font-semibold uppercase tracking-widest transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 border-transparent bg-gray-800 text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white dark:focus:bg-white dark:active:bg-gray-300']) }}>
    {{ $slot }}
</button>
