@if (session('status'))
    <div class="hotel-notice hotel-notice--success" role="status">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="hotel-notice hotel-notice--error" role="alert">
        <p class="admin-notice-title">Не удалось выполнить действие</p>
        <ul class="hotel-alert__list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
