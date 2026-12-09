<x-admin-layout title="Новая комната" section="rooms" description="Добавление номера в гостиницу">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('rooms.index') }}">Все комнаты</a></x-slot>
    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Параметры комнаты</h2></div>
        <form class="admin-form" method="POST" action="{{ route('rooms.store') }}">
            @csrf
            @include('rooms._form', ['room' => null])
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Создать комнату</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('rooms.index') }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
