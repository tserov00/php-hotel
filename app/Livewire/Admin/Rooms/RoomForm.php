<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class RoomForm extends Component
{
    #[Locked]
    public ?int $id = null;

    public $room_type_id;
    public $number;
    public $floor;

    public function mount(?int $id = null): void
    {
        if ($id !== null) {
            $room = Room::findOrFail($id);
            $this->id = $id;
            $this->fill($room->only('room_type_id', 'number', 'floor'));
        }
    }

    public function save()
    {
        $data = $this->validate([
            'room_type_id' => ['required', 'integer', Rule::exists('room_types', 'id')->whereNull('deleted_at')],
            'number' => ['required', 'string', 'max:255', Rule::unique('rooms')->ignore($this->id)],
            'floor' => ['required', 'integer', 'min:-2147483648', 'max:2147483647'],
        ]);

        $room = DB::transaction(function () use ($data) {
            RoomType::findOrFail($data['room_type_id']);
            $room = $this->id ? Room::findOrFail($this->id) : new Room();
            $room->fill($data)->save();

            return $room;
        });

        return redirect()->route('rooms.show', $room->id)
            ->with('status', $this->id ? 'Комната обновлена.' : 'Комната создана.');
    }

    public function render()
    {
        return view('livewire.admin.rooms.form', ['roomTypes' => RoomType::all()]);
    }
}
