<x-admin-layout title="Пользователи" section="users" :archive="$archive" description="Аккаунты гостей и контактные данные">
    <x-slot name="actions">
        <x-button href="{{ route('users.create') }}">Создать пользователя</x-button>
    </x-slot>

    @if ($users->isEmpty())
        <x-admin-empty :title="$archive ? 'Архив пуст' : 'Записей пока нет'" description="" />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table>
                <caption>{{ $archive ? 'Архив · ' : '' }}Всего пользователей: {{ $users->total() }}</caption>
                <thead>
                    <tr><th scope="col">ID</th><th scope="col">Пользователь</th><th scope="col">Телефон</th><th scope="col">Роль</th><th scope="col">Действия</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><a class="
                                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                            " href="{{ route('users.show', $user->id) }}">#{{ $user->id }}</a></td>
                            <td><span class="font-semibold">{{ $user->name }}</span><span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $user->email }}</span></td>
                            <td class="whitespace-nowrap">{{ $user->phone ?? '—' }}</td>
                            <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $user->hasRole('admin') ? 'bg-gray-100 text-indigo-600 dark:bg-gray-900' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $user->getRoleNames()->implode(', ') ?: 'Без роли' }}</span></td>
                            <td><div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0">
                                <x-button size="sm" variant="secondary" href="{{ route('users.show', $user->id) }}">Открыть</x-button>
                                @unless ($user->trashed())
                                <a class="
                                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                                " href="{{ route('users.edit', $user->id) }}">Изменить имя</a>
                                @endunless
                                <x-archive-button :record="$user" :action="route('users.destroy', $user->id)" />
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin-table>
        </div>
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</x-admin-layout>
