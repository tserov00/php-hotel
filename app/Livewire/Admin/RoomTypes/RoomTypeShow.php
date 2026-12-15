<?php

namespace App\Livewire\Admin\RoomTypes;

use App\Models\RoomType;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class RoomTypeShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveRoomType($id);

        return redirect()->route('roomTypes.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        return view('livewire.admin.roomTypes.show', ['roomType' => RoomType::withTrashed()->findOrFail($this->id)]);
    }
}
