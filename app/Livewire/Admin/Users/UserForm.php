<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class UserForm extends Component
{
    #[Locked]
    public ?int $id = null;

    public $name;
    public $email;
    public $phone;
    public $password;
    public $password_confirmation;

    public function mount(?int $id = null): void
    {
        if ($id !== null) {
            $this->id = $id;
            $this->fill(User::findOrFail($id)->only('name', 'email'));
        }
    }

    public function save()
    {
        $rules = ['name' => ['required', 'string', 'max:255']];

        if (!$this->id) {
            $rules['email'] = ['required', 'email', 'max:255', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
            $rules['phone'] = ['nullable', 'string', 'max:30'];
        }

        $data = $this->validate($rules);
        if ($this->id) {
            $user = User::findOrFail($this->id);
            $user->update(['name' => $data['name']]);
        } else {
            $user = DB::transaction(function () use ($data) {
                $data['password'] = Hash::make($data['password']);
                $user = User::create($data);
                $user->syncRoles(['user']);

                return $user;
            });
        }

        return redirect()->route('users.show', $user->id)
            ->with('status', $this->id ? 'Имя пользователя обновлено.' : 'Пользователь создан.');
    }

    public function render()
    {
        return view('livewire.admin.users.form');
    }
}
