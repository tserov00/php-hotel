<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header__title-wrap">
            <p class="hotel-eyebrow">Hotel</p>
            <h1 class="hotel-page-title">Поиск комнат</h1>
        </div>
    </x-slot>

    <main class="hotel-page">
        <div class="hotel-container hotel-container--narrow">
            <section class="hotel-panel hotel-search-panel">
                <div>
                    <div class="hotel-search-banner">
                        <p class="hotel-eyebrow hotel-eyebrow--light">Ваше пребывание</p>
                        <h2 class="hotel-search-banner__title">Найдите комнату для поездки</h2>
                        <p class="hotel-search-banner__copy">
                            Укажите даты и количество гостей — мы покажем типы комнат, доступные на эти даты.
                        </p>
                    </div>

                    <div class="hotel-search-content">
                        <h2 class="hotel-section-title">Параметры поездки</h2>

                        @if ($errors->any())
                            <div class="hotel-alert" role="alert">
                                <p class="hotel-alert__title">Проверьте введённые данные:</p>
                                <ul class="hotel-alert__list">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="GET" action="{{ route('search.results') }}" class="hotel-search-form">
                            <div class="hotel-field">
                                <label for="check_in" class="hotel-label">Дата заезда</label>
                                <input
                                    id="check_in"
                                    name="check_in"
                                    type="date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('check_in', $checkIn) }}"
                                    required
                                    class="hotel-input"
                                >
                            </div>

                            <div class="hotel-field">
                                <label for="check_out" class="hotel-label">Дата выезда</label>
                                <input
                                    id="check_out"
                                    name="check_out"
                                    type="date"
                                    min="{{ now()->addDay()->toDateString() }}"
                                    value="{{ old('check_out', $checkOut) }}"
                                    required
                                    class="hotel-input"
                                >
                            </div>

                            <div class="hotel-field">
                                <label for="guests" class="hotel-label">Количество гостей</label>
                                <input
                                    id="guests"
                                    name="guests"
                                    type="number"
                                    min="1"
                                    value="{{ old('guests', $guests) }}"
                                    required
                                    class="hotel-input"
                                >
                            </div>

                            <button
                                type="submit"
                                class="hotel-button hotel-button--wide hotel-button--large"
                            >
                                Найти комнаты
                            </button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </main>
</x-app-layout>
