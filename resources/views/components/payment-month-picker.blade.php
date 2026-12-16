@props(['selectedMonth'])

<div class="flex flex-wrap items-end gap-3 text-sm font-medium text-gray-900 dark:text-gray-100"
     x-data="{
         year: '',
         get validYear() { return /^[0-9]{1,4}$/.test(this.year) && Number(this.year) > 0 },
         monthValue(number) { return String(this.year).padStart(4, '0') + '-' + String(number).padStart(2, '0') }
     }">
    <div>
        <span id="payment-month-label">Месяц оплаты</span>
        <button type="button" aria-haspopup="dialog" aria-labelledby="payment-month-label payment-month-value"
                x-on:click="year = {{ $selectedMonth?->year ?? now()->year }}; $refs.calendar.showModal()"
                class="mt-1 flex min-h-11 items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 shadow-sm hover:border-indigo-500 dark:border-gray-600 dark:bg-gray-700">
            <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="3"/>
                <path d="M7 3v4M17 3v4M3 10h18M8 15h1m3 0h1m3 0h1"/>
            </svg>
            <span id="payment-month-value">{{ $selectedMonth ? \Illuminate\Support\Str::ucfirst($selectedMonth->locale('ru')->isoFormat('MMMM YYYY')) : 'За всё время' }}</span>
        </button>
    </div>

    @if ($selectedMonth)
        <button type="button" wire:click="$set('month', '')"
                class="min-h-11 rounded-xl border border-gray-300 px-4 font-semibold text-indigo-600 hover:bg-gray-50 dark:border-gray-600 dark:text-indigo-400 dark:hover:bg-gray-700">
            За всё время
        </button>
    @endif

    <dialog x-ref="calendar" aria-label="Выберите месяц оплаты" x-on:click.self="$refs.calendar.close()"
            class="m-auto w-96 rounded-2xl bg-white p-0 text-gray-900 shadow-xl backdrop:bg-gray-900/50 dark:bg-gray-800 dark:text-gray-100">
        <div class="p-4 sm:p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">Месяц оплаты</h2>
                <button type="button" aria-label="Закрыть" x-on:click="$refs.calendar.close()"
                        class="rounded-lg px-3 py-1 text-xl hover:bg-gray-100 dark:hover:bg-gray-700">×</button>
            </div>
            <div class="mb-4 flex items-center justify-between gap-3">
                <button type="button" aria-label="Предыдущий год" x-on:click="year = Number(year) - 1"
                        x-bind:disabled="!validYear || year <= 1"
                        class="h-10 w-10 rounded-xl text-xl hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700">‹</button>
                <input type="text" inputmode="numeric" maxlength="4" aria-label="Год" x-model="year"
                       x-on:focus="$el.select()" x-bind:aria-invalid="!validYear"
                       class="w-28 rounded-xl border-gray-300 bg-transparent text-center font-semibold tabular-nums focus:border-indigo-600 focus:ring-indigo-600 dark:border-gray-600">
                <button type="button" aria-label="Следующий год" x-on:click="year = Number(year) + 1"
                        x-bind:disabled="!validYear || year >= 9999"
                        class="h-10 w-10 rounded-xl text-xl hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700">›</button>
            </div>
            <div class="grid grid-cols-3 gap-1">
                @for ($number = 1; $number <= 12; $number++)
                    <button type="button" x-bind:disabled="!validYear"
                            x-bind:aria-pressed="monthValue({{ $number }}) === $wire.month"
                            x-on:click="$refs.calendar.close(); $wire.$set('month', monthValue({{ $number }}))"
                            class="min-h-11 rounded-xl text-sm hover:bg-indigo-50 hover:text-indigo-700 aria-pressed:bg-indigo-600 aria-pressed:text-white disabled:opacity-40 dark:hover:bg-indigo-900 dark:hover:text-white">
                        {{ \Illuminate\Support\Str::ucfirst(now()->startOfYear()->month($number)->locale('ru')->isoFormat('MMMM')) }}
                    </button>
                @endfor
            </div>
        </div>
    </dialog>
</div>
