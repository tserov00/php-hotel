<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            [
                'name' => 'Эконом — 1 место',
                'description' => 'Эконом-комната для одного гостя.',
                'capacity' => 1,
                'price_per_night' => 80,
                'area' => 12,
                'photo_path' => 'photos/room1.jpg',
            ],
            [
                'name' => 'Эконом — 2 места',
                'description' => 'Эконом-комната для двух гостей.',
                'capacity' => 2,
                'price_per_night' => 100,
                'area' => 18,
                'photo_path' => 'photos/room2.jpg',
            ],
            [
                'name' => 'Эконом — 4 места',
                'description' => 'Эконом-комната для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => 140,
                'area' => 28,
                'photo_path' => 'photos/room3.jpg',
            ],
            [
                'name' => 'Комфорт — 1 место',
                'description' => 'Комфортная комната для одного гостя.',
                'capacity' => 1,
                'price_per_night' => 120,
                'area' => 16,
                'photo_path' => 'photos/room4.jpg',
            ],
            [
                'name' => 'Комфорт — 2 места',
                'description' => 'Комфортная комната для двух гостей.',
                'capacity' => 2,
                'price_per_night' => 150,
                'area' => 24,
                'photo_path' => 'photos/room5.jpg',
            ],
            [
                'name' => 'Комфорт — 4 места',
                'description' => 'Комфортная комната для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => 200,
                'area' => 36,
                'photo_path' => 'photos/room6.jpg',
            ],
            [
                'name' => 'Люкс — 1 место',
                'description' => 'Комната люкс для одного гостя.',
                'capacity' => 1,
                'price_per_night' => 200,
                'area' => 24,
                'photo_path' => 'photos/room7.jpg',
            ],
            [
                'name' => 'Люкс — 2 места',
                'description' => 'Комната люкс для двух гостей.',
                'capacity' => 2,
                'price_per_night' => 250,
                'area' => 35,
                'photo_path' => 'photos/room8.jpg',
            ],
            [
                'name' => 'Люкс — 4 места',
                'description' => 'Просторная комната люкс для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => 350,
                'area' => 50,
                'photo_path' => 'photos/room9.jpg',
            ],
        ];

        foreach ($roomTypes as $roomTypeData) {
            $photoPath = $roomTypeData['photo_path'];
            $storedPath = Storage::disk('public')->putFileAs(
                'photos',
                resource_path($photoPath),
                basename($photoPath)
            );

            if ($storedPath === false) {
                throw new RuntimeException('Не удалось сохранить фотографию: '.$photoPath);
            }

            $previousName = str_replace('Комфорт', 'Стандарт', $roomTypeData['name']);
            $roomType = RoomType::where('name', $roomTypeData['name'])->first()
                ?? RoomType::where('name', $previousName)->first()
                ?? new RoomType();

            $roomType->fill($roomTypeData);
            $roomType->save();
        }
    }
}
