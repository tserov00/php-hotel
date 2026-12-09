<x-admin-layout title="Редактировать комнату" section="rooms" :description="'Комната '.$room->number">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('rooms.show', $room->id) }}">К комнате</a></x-slot>
    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Параметры комнаты</h2></div>
        <form class="admin-form" method="POST" action="{{ route('rooms.update', $room->id) }}">
            @csrf
            @method('PUT')
            @include('rooms._form')
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Сохранить изменения</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('rooms.show', $room->id) }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
