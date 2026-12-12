<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-md border px-4 py-2 text-xs font-semibold uppercase tracking-widest transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 border-transparent bg-red-600 text-white hover:bg-red-500 active:bg-red-700 focus-visible:outline-red-500']) }}>
    {{ $slot }}
</button>
