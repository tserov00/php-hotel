<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Throwable;
use App\Models\Room;

class RoomTypeController extends Controller
{
    public function index()
    {
        return view('roomTypes.index', ['roomTypes' => RoomType::paginate(10)]);
    }

    public function create()
    {
        return view('roomTypes.create');
    }

    public function store(Request $request)
    {
        $this->validateRoomType($request);
        $photoPath = $this->storePhoto($request);

        try {
            $roomType = RoomType::create([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'capacity' => $request->input('capacity'),
                'price_per_night' => $request->input('price_per_night'),
                'area' => $request->input('area'),
                'photo_path' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            $this->deleteUploadedPhoto($photoPath);
            throw $exception;
        }

        return redirect()->route('roomTypes.show', $roomType->id)
            ->with('status', 'Тип комнаты создан.');
    }

    public function show(string $id)
    {
        return view('roomTypes.show', ['roomType' => RoomType::findOrFail($id)]);
    }

    public function edit(string $id)
    {
        return view('roomTypes.edit', ['roomType' => RoomType::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $roomType = RoomType::findOrFail($id);
        $this->validateRoomType($request, $roomType);

        $oldPhotoPath = $roomType->photo_path;
        $newPhotoPath = $this->storePhoto($request);

        $photoPath = $oldPhotoPath;
        if ($newPhotoPath !== null) {
            $photoPath = $newPhotoPath;
        }

        try {
            $roomType->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'capacity' => $request->input('capacity'),
                'price_per_night' => $request->input('price_per_night'),
                'area' => $request->input('area'),
                'photo_path' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            $this->deleteUploadedPhoto($newPhotoPath);
            throw $exception;
        }

        if ($newPhotoPath !== null) {
            $this->deleteUploadedPhoto($oldPhotoPath);
        }

        return redirect()->route('roomTypes.show', $roomType->id)
            ->with('status', 'Тип комнаты обновлён.');
    }


    public function destroy(string $id)
    {
        $roomType = RoomType::findOrFail($id);

        if (Room::where('room_type_id', $roomType->id)->exists()) {
            return back()->withErrors([
                'roomType' => 'Нельзя удалить тип комнаты, к которому привязаны комнаты.',
            ]);
        }

        $photoPath = $roomType->photo_path;

        $roomType->delete();

        $this->deleteUploadedPhoto($photoPath);

        return redirect()->route('roomTypes.index')
            ->with('status', 'Тип комнаты удалён.');
    }

    private function validateRoomType(Request $request, ?RoomType $roomType = null): void
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('room_types', 'name')->ignore($roomType)],
            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'price_per_night' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'area' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function storePhoto(Request $request): ?string
    {
        if (!$request->hasFile('photo')) {
            return null;
        }

        $photo = $request->file('photo');
        $fileName = $photo->hashName();

        try {
            $photo->move(public_path('photos'), $fileName);
        } catch (FileException $exception) {
            throw ValidationException::withMessages([
                'photo' => 'Не удалось сохранить фото. Попробуйте ещё раз.',
            ]);
        }

        return 'photos/'.$fileName;
    }

    private function deleteUploadedPhoto(?string $path): void
    {
        if (preg_match('~^photos/room[1-9]\.jpg$~', $path)) {
            return;
        }

        if (!RoomType::where('photo_path', $path)->exists()) {
            File::delete(public_path($path));
        }
    }
}
