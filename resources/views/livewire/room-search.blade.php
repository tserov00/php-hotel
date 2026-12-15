<x-page>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Hotel</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Поиск комнат</h1>
        </div>
    </x-slot>

    <section class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-5xl">
            <section class="overflow-hidden rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl">
                <div>
                    <div class="bg-indigo-700 px-8 py-10 text-white">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-200">Ваше пребывание</p>
                        <h2 class="mt-4 text-3xl font-semibold leading-tight">Найдите комнату для поездки</h2>
                        <p class="mt-4 max-w-lg text-indigo-100">
                            Укажите даты и количество гостей — мы покажем типы комнат, доступные на эти даты.
                        </p>
                    </div>

                    <div class="p-6 sm:p-10">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Параметры поездки</h2>

                        @if ($errors->any())
                            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                                <p class="font-semibold">Проверьте введённые данные:</p>
                                <ul class="mt-2 list-disc ps-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form wire:submit="search" class="mt-6 grid gap-5 md:grid-cols-4 md:items-end">
                            <div class="min-w-0">
                                <label for="check_in" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Дата заезда</label>
                                <input
                                    id="check_in"
                                    wire:model="check_in"
                                    type="date"
                                    min="{{ now()->toDateString() }}"
                                    required
                                    class="
                                        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                        dark:text-white
                                    "
                                >
                            </div>

                            <div class="min-w-0">
                                <label for="check_out" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Дата выезда</label>
                                <input
                                    id="check_out"
                                    wire:model="check_out"
                                    type="date"
                                    min="{{ now()->addDay()->toDateString() }}"
                                    required
                                    class="
                                        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                        dark:text-white
                                    "
                                >
                            </div>

                            <div class="min-w-0">
                                <label for="guests" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Количество гостей</label>
                                <input
                                    id="guests"
                                    wire:model="guests"
                                    type="number"
                                    min="1"
                                    required
                                    class="
                                        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                        dark:text-white
                                    "
                                >
                            </div>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-12 px-6 py-2.5
                                           border-transparent bg-indigo-600 text-white hover:bg-indigo-700 w-full">Найти комнаты</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </section>
</x-page>
