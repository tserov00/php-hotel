<x-admin-layout title="Новый пользователь" section="users" description="Создание аккаунта гостя">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('users.index') }}">Все пользователи</a></x-slot>

    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Данные аккаунта</h2><span class="hotel-badge hotel-badge--muted admin-badge">Роль: user</span></div>
        <form class="admin-form" method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="admin-form__wide">
                <label class="hotel-label" for="name">Имя</label>
                <input class="hotel-input" id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" autocomplete="name" required>
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div>
                <label class="hotel-label" for="email">Email</label>
                <input class="hotel-input" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                <x-input-error :messages="$errors->get('email')" />
            </div>
            <div>
                <label class="hotel-label" for="phone">Телефон</label>
                <input class="hotel-input" id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" autocomplete="tel">
                <x-input-error :messages="$errors->get('phone')" />
            </div>
            <div>
                <label class="hotel-label" for="password">Пароль</label>
                <input class="hotel-input" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                <p class="admin-form__hint">Не менее 8 символов.</p>
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <label class="hotel-label" for="password_confirmation">Подтверждение пароля</label>
                <input class="hotel-input" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Создать пользователя</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('users.index') }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
