@if (session('status'))
    <div class="mb-4 rounded-xl border p-4 text-sm border-green-300 bg-green-50 text-green-800 dark:border-green-800 dark:bg-green-950 dark:text-green-200" role="status">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
        <p class="font-semibold">Не удалось выполнить действие</p>
        <ul class="mt-2 list-disc ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
