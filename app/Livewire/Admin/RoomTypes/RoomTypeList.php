<?php

namespace App\Livewire\Admin\RoomTypes;

use App\Models\RoomType;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class RoomTypeList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveRoomType($id);

        return redirect()->route('roomTypes.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        $query = RoomType::query();
        $archive = $this->archive;
        if ($archive) {
            $query->onlyTrashed();
        }

        return view('livewire.admin.roomTypes.index', ['roomTypes' => $query->paginate(10), 'archive' => $archive]);
    }
}
