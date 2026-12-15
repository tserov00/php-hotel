<x-admin-layout title="Пользователи" section="users" :archive="$archive" description="Аккаунты гостей и контактные данные">
    <x-slot name="actions">
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Создать пользователя</a>
    </x-slot>

    <x-admin-table :records="$users" :archive="$archive">
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего пользователей: {{ $users->total() }}</caption>
        <thead>
            <tr><th scope="col">ID</th><th scope="col">Пользователь</th><th scope="col">Телефон</th><th scope="col">Роль</th><th scope="col">Действия</th></tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr wire:key="row-{{ $user->id }}">
                    <td><a class="
                        font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                        focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                    " href="{{ route('users.show', $user->id) }}">#{{ $user->id }}</a></td>
                    <td><span class="font-semibold">{{ $user->name }}</span><span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $user->email }}</span></td>
                    <td class="whitespace-nowrap">{{ $user->phone ?? '—' }}</td>
                    <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $user->hasRole('admin') ? 'bg-gray-100 text-indigo-600 dark:bg-gray-900' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $user->getRoleNames()->implode(', ') ?: 'Без роли' }}</span></td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('users.show', $user->id) }}"
                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @unless ($user->trashed())
                        <a class="
                            font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                            focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                        " href="{{ route('users.edit', $user->id) }}">Изменить имя</a>
                        @endunless
                        @if (!$user->trashed() && $user->id !== auth()->id())
                            <button type="button" wire:click="archiveRecord({{ $user->id }})"
                                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
                        @endif
                    </div></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin-table>
</x-admin-layout>
