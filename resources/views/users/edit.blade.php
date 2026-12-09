<x-admin-layout title="Изменить имя пользователя" section="users" :description="$user->email">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('users.show', $user->id) }}">К пользователю</a></x-slot>

    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Имя пользователя</h2></div>
        <form class="admin-form" method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="admin-form__wide">
                <label class="hotel-label" for="name">Имя</label>
                <input class="hotel-input" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Сохранить изменения</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('users.show', $user->id) }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
