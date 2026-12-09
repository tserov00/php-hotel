<x-admin-layout title="Редактировать тип комнаты" section="roomTypes" :description="$roomType->name">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('roomTypes.show', $roomType->id) }}">К типу комнаты</a></x-slot>
    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Параметры размещения</h2></div>
        <form class="admin-form" method="POST" action="{{ route('roomTypes.update', $roomType->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('roomTypes._form')
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Сохранить изменения</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('roomTypes.show', $roomType->id) }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
