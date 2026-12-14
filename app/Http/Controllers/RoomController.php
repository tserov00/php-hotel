<?php

namespace App\Http\Controllers;

use App\Services\ArchiveService;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType');
        $archive = $request->boolean('archive');
        if ($archive) {
            $query->onlyTrashed()->with(['roomType' => fn ($query) => $query->withTrashed()]);
        }

        return view('rooms.index', ['rooms' => $query->paginate(10)->withQueryString(), 'archive' => $archive]);
    }

    public function create()
    {
        return view('rooms.create', ['roomTypes' => RoomType::all()]);
    }

    public function store(Request $request)
    {
        $this->validateRoom($request);

        $room = DB::transaction(function () use ($request) {
            RoomType::whereKey($request->input('room_type_id'))->firstOrFail();

            return Room::create([
                'room_type_id' => $request->input('room_type_id'),
                'number' => $request->input('number'),
                'floor' => $request->input('floor'),
            ]);
        });

        return redirect()->route('rooms.show', $room->id)
            ->with('status', 'Комната создана.');
    }

    public function show(string $id)
    {
        return view('rooms.show', ['room' => Room::withTrashed()->with(['roomType' => fn ($query) => $query->withTrashed()])->findOrFail($id)]);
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

        DB::transaction(function () use ($request, $room) {
            RoomType::whereKey($request->input('room_type_id'))->firstOrFail();
            $room = Room::whereKey($room->id)->firstOrFail();
            $room->update([
                'room_type_id' => $request->input('room_type_id'),
                'number' => $request->input('number'),
                'floor' => $request->input('floor'),
            ]);
        });

        return redirect()->route('rooms.show', $room->id)
            ->with('status', 'Комната обновлена.');
    }

    public function destroy(string $id, ArchiveService $archiveService)
    {
        Room::findOrFail($id);
        $archiveService->archiveRoom((int) $id);

        return redirect()->route('rooms.index')
            ->with('status', 'Запись отправлена в архив.');
    }

    private function validateRoom(Request $request, ?Room $room = null): void
    {
        $request->validate([
            'room_type_id' => ['required', 'integer', Rule::exists('room_types', 'id')->whereNull('deleted_at')],
            'number' => ['required', 'string', 'max:255', Rule::unique('rooms', 'number')->ignore($room)],
            'floor' => ['required', 'integer', 'min:-2147483648', 'max:2147483647'],
        ]);
    }
}
