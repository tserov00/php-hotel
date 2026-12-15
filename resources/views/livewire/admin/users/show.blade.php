<x-admin-layout :title="$user->name" section="users" :description="'Пользователь №'.$user->id">
    <x-slot name="actions">
        <a href="{{ route('users.index', $user->trashed() ? ['archive' => 1] : []) }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Все пользователи</a>
        @unless ($user->trashed())
            <a href="{{ route('users.edit', $user->id) }}"
               class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                      border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Изменить имя</a>
        @endunless

        @if (!$user->trashed() && $user->id !== auth()->id())
            <button type="button" wire:click="archiveRecord({{ $user->id }})"
                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
        @endif
    </x-slot>

    <x-archive-notice :record="$user" />

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Данные пользователя</h2>
            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $user->hasRole('admin') ? 'bg-gray-100 text-indigo-600 dark:bg-gray-900' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $user->getRoleNames()->implode(', ') ?: 'Без роли' }}</span>
        </div>
        <dl class="
            grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-[0.8125rem] [&_dt]:text-gray-600
            dark:[&_dt]:text-gray-300 [&_dd]:text-base [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]
            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
        ">
            <div><dt>Имя</dt><dd>{{ $user->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            <div><dt>Телефон</dt><dd>{{ $user->phone ?? 'Не указан' }}</dd></div>
            <div><dt>Дата регистрации</dt><dd>{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</dd></div>
        </dl>
    </section>
</x-admin-layout>
