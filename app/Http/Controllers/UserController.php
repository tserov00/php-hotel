<?php

namespace App\Http\Controllers;

use App\Services\ArchiveService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');
        $archive = $request->boolean('archive');
        if ($archive) {
            $query->onlyTrashed();
        }

        return view('users.index', ['users' => $query->paginate(10)->withQueryString(), 'archive' => $archive]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'phone' => $request->input('phone'),
            ]);

            $user->syncRoles(['user']);

            return $user;
        });

        return redirect()->route('users.show', $user->id)
            ->with('status', 'Пользователь создан.');
    }

    public function destroy(string $id, ArchiveService $archiveService)
    {
        User::findOrFail($id);
        $archiveService->archiveUser((int) $id);

        return redirect()->route('users.index')
            ->with('status', 'Запись отправлена в архив.');
    }

    public function show(string $id)
    {
        return view('users.show', ['user' => User::withTrashed()->findOrFail($id)]);
    }

    public function edit(string $id)
    {
        return view('users.edit', ['user' => User::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($user, $request) {
            $user = User::whereKey($user->id)->firstOrFail();
            $user->update([
                'name' => $request->input('name'),
            ]);
        });

        return redirect()->route('users.show', $user->id)
            ->with('status', 'Имя пользователя обновлено.');
    }
}
