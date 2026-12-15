<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class UserList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveUser($id);

        return redirect()->route('users.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        $query = User::with('roles');
        $archive = $this->archive;
        if ($archive) {
            $query->onlyTrashed();
        }

        return view('livewire.admin.users.index', ['users' => $query->paginate(10), 'archive' => $archive]);
    }
}
