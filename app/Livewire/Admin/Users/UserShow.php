<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class UserShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveUser($id);

        return redirect()->route('users.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        return view('livewire.admin.users.show', ['user' => User::withTrashed()->findOrFail($this->id)]);
    }
}
