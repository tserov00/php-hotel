<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class RoomList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveRoom($id);

        return redirect()->route('rooms.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        $query = Room::with('roomType');
        $archive = $this->archive;
        if ($archive) {
            $query->onlyTrashed()->with(['roomType' => fn ($query) => $query->withTrashed()]);
        }

        return view('livewire.admin.rooms.index', ['rooms' => $query->paginate(10), 'archive' => $archive]);
    }
}
