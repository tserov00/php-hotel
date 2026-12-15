<dialog
    id="booking-confirmation"
    class="
        m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-hidden rounded-[1.25rem]
        border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-0 text-gray-900
        dark:text-gray-50 shadow-2xl backdrop:bg-slate-900/[.65] backdrop:backdrop-blur-sm
    "
    aria-labelledby="booking-dialog-title"
    aria-describedby="booking-dialog-description"
    data-booking-dialog
    wire:ignore.self
    x-data
    x-init="if ($wire.roomTypeId) $el.showModal()"
    x-on:show-confirmation.window="$el.showModal(); $refs.content.scrollTop = 0"
    x-on:click.self="$el.close()"
>
    <form
        class="flex max-h-[calc(100dvh_-_2rem)] flex-col"
        wire:submit="reserve"
    >
        <div x-ref="content" class="min-h-0 overflow-y-auto p-5 min-[481px]:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Ваше бронирование</p>
                    <h2 id="booking-dialog-title" class="mt-2 text-2xl font-semibold leading-snug">Подтвердите поездку</h2>
                </div>
                <button type="button" class="
                    inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-gray-600
                    dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 [&_svg]:h-5
                    [&_svg]:w-5
                " aria-label="Закрыть" x-on:click="$el.closest('dialog').close()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <p class="mt-5 text-lg font-medium">{{ $roomType?->name }}</p>

            <dl class="
                mt-5 grid grid-cols-2 gap-5 rounded-xl border border-gray-200 dark:border-gray-700 p-5
                [&_dt]:text-xs [&_dt]:text-gray-500 dark:[&_dt]:text-gray-400 [&_dd]:mt-1 [&_dd]:font-semibold
            ">
                <div>
                    <dt>Заезд</dt>
                    <dd>{{ $checkIn->format('d.m.Y') }}</dd>
                </div>
                <div>
                    <dt>Выезд</dt>
                    <dd>{{ $checkOut->format('d.m.Y') }}</dd>
                </div>
                <div>
                    <dt>Гостей</dt>
                    <dd>{{ $guests }}</dd>
                </div>
                <div>
                    <dt>Ночей</dt>
                    <dd>{{ $nights }}</dd>
                </div>
            </dl>

            <section class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700" aria-labelledby="booking-services-title">
                <h3 id="booking-services-title" class="text-lg font-semibold">Дополнительные услуги</h3>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Можно продолжить без услуг.</p>

                <fieldset class="mt-4 space-y-2">
                    <legend class="mb-2 text-sm font-semibold">Питание на {{ $guests }} гостей и {{ $nights }} ночей</legend>
                    <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                        <input type="radio" name="meal_plan" wire:model.live="mealPlan" value="" class="text-indigo-600 focus:ring-indigo-600">
                        <span class="text-sm">Без питания</span>
                    </label>
                    @foreach ($services->filter(fn ($service) => $service->isMealPlan()) as $service)
                        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700" wire:key="service-{{ $service->id }}">
                            <label class="flex items-start gap-3">
                                <input type="radio" name="meal_plan" wire:model.live="mealPlan" value="{{ $service->id }}" class="mt-1 text-indigo-600 focus:ring-indigo-600">
                                <span class="min-w-0 flex-1 text-sm">
                                    <span class="block font-medium">{{ $service->name }}</span>
                                    <span class="text-gray-600 dark:text-gray-300">{{ $serviceQuantities[$service->id] }} приёмов пищи · {{ number_format((float) $service->price_per_unit * $serviceQuantities[$service->id], 2, ',', ' ') }}</span>
                                </span>
                            </label>
                        </div>
                    @endforeach
                </fieldset>

                <div class="mt-4 space-y-3">
                    @foreach ($services->reject(fn ($service) => $service->isMealPlan()) as $service)
                        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700" wire:key="service-{{ $service->id }}">
                            <label class="flex items-start gap-3">
                                <input type="checkbox" wire:model.live="selected.{{ $service->id }}" class="mt-1 rounded text-indigo-600 focus:ring-indigo-600">
                                <span class="text-sm"><span class="block font-medium">{{ $service->name }}</span><span class="text-gray-600 dark:text-gray-300">{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }} за единицу</span></span>
                            </label>

                            <label class="mt-3 flex items-center justify-between gap-3 text-sm">
                                Количество — {{ $service->name }}
                                <input type="number" wire:model.live.debounce.300ms="quantities.{{ $service->id }}" min="1" max="4294967295" required @disabled(empty($selected[$service->id])) class="w-24 shrink-0 rounded-lg border-gray-300 bg-white text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </label>
                        </div>
                    @endforeach
                </div>
            </section>
            <label for="comment" class="mt-5 block text-sm">Комментарий</label>
            <textarea id="comment" wire:model="comment" maxlength="5000" rows="2"
                      class="mt-2 w-full rounded-xl border-gray-300 dark:bg-gray-700"></textarea>
        </div>

        <div class="shrink-0 border-t border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800 min-[481px]:px-8">
            <div class="
                flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 [&_span]:text-sm
                [&_span]:text-gray-600 dark:[&_span]:text-gray-300 [&_strong]:text-[1.75rem]
                [&_strong]:font-semibold
            ">
                <span>Итого за проживание и услуги</span>
                @php($price = $total !== null ? number_format((float) $total, 2, ',', ' ') : '—')
                <strong data-total-price="{{ $price }}">{{ $price }}</strong>
            </div>

            @if ($errors->any())
                <p role="alert" class="mt-2 text-sm text-red-600">{{ $errors->first() }}</p>
            @endif
            <p id="booking-dialog-description" class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                После подтверждения вы перейдёте на страницу оплаты. Бронирование появится только после успешной оплаты.
            </p>

            <div class="mt-4 flex flex-col-reverse justify-end gap-3 min-[481px]:flex-row">
                <button type="button" x-on:click="$el.closest('dialog').close()"
                        class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                               border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Отмена</button>
                <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                               border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Подтвердить</button>
            </div>
        </div>
    </form>
</dialog>
