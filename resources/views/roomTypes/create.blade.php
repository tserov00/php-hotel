<x-admin-layout title="Новый тип комнаты" section="roomTypes" description="Категория размещения и её параметры">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('roomTypes.index') }}">Все типы комнат</a></x-slot>
    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Параметры размещения</h2></div>
        <form class="admin-form" method="POST" action="{{ route('roomTypes.store') }}" enctype="multipart/form-data">
            @csrf
            @include('roomTypes._form', ['roomType' => null])
            <div class="admin-form__wide admin-actions admin-actions--footer">
                <button class="hotel-button" type="submit">Создать тип комнаты</button>
                <a class="hotel-button hotel-button--secondary" href="{{ route('roomTypes.index') }}">Отмена</a>
            </div>
        </form>
    </section>
</x-admin-layout>
