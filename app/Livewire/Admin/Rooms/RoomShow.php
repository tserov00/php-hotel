<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class RoomShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveRoom($id);

        return redirect()->route('rooms.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        return view('livewire.admin.rooms.show', ['room' => Room::withTrashed()->with(['roomType' => fn ($query) => $query->withTrashed()])->findOrFail($this->id)]);
    }
}
