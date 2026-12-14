<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms.index', ['rooms' => Room::with('roomType')->paginate(10)]);
    }

    public function create()
    {
        return view('rooms.create', ['roomTypes' => RoomType::all()]);
    }

    public function store(Request $request)
    {
        $this->validateRoom($request);

        $room = Room::create([
            'room_type_id' => $request->input('room_type_id'),
            'number' => $request->input('number'),
            'floor' => $request->input('floor'),
        ]);

        return redirect()->route('rooms.show', $room->id)
            ->with('status', 'Комната создана.');
    }

    public function show(string $id)
    {
        return view('rooms.show', ['room' => Room::with('roomType')->findOrFail($id)]);
    }

    public function edit(string $id)
    {
        return view('rooms.edit', [
            'room' => Room::findOrFail($id),
            'roomTypes' => RoomType::all(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $room = Room::findOrFail($id);
        $this->validateRoom($request, $room);

        $room->update([
            'room_type_id' => $request->input('room_type_id'),
            'number' => $request->input('number'),
            'floor' => $request->input('floor'),
        ]);

        return redirect()->route('rooms.show', $room->id)
            ->with('status', 'Комната обновлена.');
    }

    public function destroy(string $id)
    {
        $room = Room::findOrFail($id);

        if (Booking::where('room_id', $room->id)->exists()) {
            return back()->withErrors(['room' => 'Нельзя удалить комнату, с которой связаны бронирования.']);
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('status', 'Комната удалена.');
    }

    private function validateRoom(Request $request, ?Room $room = null): void
    {
        $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'number' => ['required', 'string', 'max:255', Rule::unique('rooms', 'number')->ignore($room)],
            'floor' => ['required', 'integer', 'min:-2147483648', 'max:2147483647'],
        ]);
    }
}
