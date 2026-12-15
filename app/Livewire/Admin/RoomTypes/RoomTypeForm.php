<?php

namespace App\Livewire\Admin\RoomTypes;

use App\Models\RoomType;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
class RoomTypeForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $id = null;

    public $name;
    public $description;
    public $capacity;
    public $price_per_night;
    public $area;
    public $photo;

    public function mount(?int $id = null): void
    {
        if ($id !== null) {
            $roomType = RoomType::findOrFail($id);
            $this->id = $id;
            $this->fill($roomType->only('name', 'description', 'capacity', 'price_per_night', 'area'));
        }
    }

    public function save()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('room_types')->ignore($this->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'price_per_night' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'area' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.max' => 'Размер фото не должен превышать 2 МБ.',
            'photo.image' => 'Выберите изображение в формате JPG, PNG или WebP.',
            'photo.mimes' => 'Выберите изображение в формате JPG, PNG или WebP.',
        ]);

        $roomType = $this->id ? RoomType::findOrFail($this->id) : new RoomType();
        $oldPhoto = $roomType->photo_path;
        $newPhoto = $this->storePhoto();

        try {
            $roomType->fill($this->only('name', 'description', 'capacity', 'price_per_night', 'area'));
            $roomType->photo_path = $newPhoto ?? $oldPhoto;
            $roomType->save();
        } catch (Throwable $exception) {
            $this->deleteUploadedPhoto($newPhoto);
            throw $exception;
        }

        if ($newPhoto) {
            $this->deleteUploadedPhoto($oldPhoto);
        }

        return redirect()->route('roomTypes.show', $roomType->id)
            ->with('status', $this->id ? 'Тип комнаты обновлён.' : 'Тип комнаты создан.');
    }

    private function storePhoto(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        File::ensureDirectoryExists(public_path('photos'));
        $path = 'photos/'.$this->photo->hashName();

        if (!File::copy($this->photo->getRealPath(), public_path($path))) {
            throw ValidationException::withMessages(['photo' => 'Не удалось сохранить фото. Попробуйте ещё раз.']);
        }

        return $path;
    }

    private function deleteUploadedPhoto(?string $path): void
    {
        if (!$path || !preg_match('~^photos/[a-zA-Z0-9]{40}\.(jpe?g|png|webp)$~', $path)) {
            return;
        }

        if (!RoomType::withTrashed()->where('photo_path', $path)->exists()) {
            File::delete(public_path($path));
        }
    }

    public function render()
    {
        return view('livewire.admin.roomTypes.form', [
            'roomType' => $this->id ? RoomType::findOrFail($this->id) : null,
        ]);
    }
}
