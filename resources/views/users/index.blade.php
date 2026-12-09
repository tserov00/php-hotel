<x-admin-layout title="Пользователи" section="users" description="Аккаунты гостей и контактные данные">
    <x-slot name="actions">
        <a class="hotel-button" href="{{ route('users.create') }}">Создать пользователя</a>
    </x-slot>

    @if ($users->isEmpty())
        <x-admin-empty title="Пользователей пока нет" description="Создайте аккаунт для гостя с помощью кнопки выше." />
    @else
        <div class="hotel-panel admin-table-scroll">
            <table class="admin-table">
                <caption>Всего пользователей: {{ $users->count() }}</caption>
                <thead>
                    <tr><th scope="col">ID</th><th scope="col">Пользователь</th><th scope="col">Телефон</th><th scope="col">Роль</th><th scope="col">Действия</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><a class="admin-link" href="{{ route('users.show', $user->id) }}">#{{ $user->id }}</a></td>
                            <td><span class="admin-table__primary">{{ $user->name }}</span><span class="admin-table__secondary">{{ $user->email }}</span></td>
                            <td class="admin-nowrap">{{ $user->phone ?? '—' }}</td>
                            <td><span class="hotel-badge admin-badge {{ $user->hasRole('admin') ? 'admin-badge--accent' : 'hotel-badge--muted' }}">{{ $user->getRoleNames()->implode(', ') ?: 'Без роли' }}</span></td>
                            <td><div class="admin-actions">
                                <a class="hotel-button hotel-button--secondary admin-button--small" href="{{ route('users.show', $user->id) }}">Открыть</a>
                                <a class="admin-link" href="{{ route('users.edit', $user->id) }}">Изменить имя</a>
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
