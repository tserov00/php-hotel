<div>
    <header class="bg-white shadow dark:bg-gray-800">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{ $header }}
        </div>
    </header>

    @if (session('error'))
        <div role="alert" class="mx-auto mt-4 max-w-7xl rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{ $slot }}
</div>
