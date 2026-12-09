<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;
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
                'price_per_night' => '3000.00',
                'area' => 12,
                'photo_path' => 'photos/room1.jpg',
            ],
            [
                'name' => 'Эконом — 2 места',
                'description' => 'Эконом-комната для двух гостей.',
                'capacity' => 2,
                'price_per_night' => '3900.00',
                'area' => 18,
                'photo_path' => 'photos/room2.jpg',
            ],
            [
                'name' => 'Эконом — 4 места',
                'description' => 'Эконом-комната для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => '5500.00',
                'area' => 28,
                'photo_path' => 'photos/room3.jpg',
            ],
            [
                'name' => 'Комфорт — 1 место',
                'description' => 'Комфортная комната для одного гостя.',
                'capacity' => 1,
                'price_per_night' => '4500.00',
                'area' => 16,
                'photo_path' => 'photos/room4.jpg',
            ],
            [
                'name' => 'Комфорт — 2 места',
                'description' => 'Комфортная комната для двух гостей.',
                'capacity' => 2,
                'price_per_night' => '5500.00',
                'area' => 24,
                'photo_path' => 'photos/room5.jpg',
            ],
            [
                'name' => 'Комфорт — 4 места',
                'description' => 'Комфортная комната для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => '7500.00',
                'area' => 36,
                'photo_path' => 'photos/room6.jpg',
            ],
            [
                'name' => 'Люкс — 1 место',
                'description' => 'Комната люкс для одного гостя.',
                'capacity' => 1,
                'price_per_night' => '7000.00',
                'area' => 24,
                'photo_path' => 'photos/room7.jpg',
            ],
            [
                'name' => 'Люкс — 2 места',
                'description' => 'Комната люкс для двух гостей.',
                'capacity' => 2,
                'price_per_night' => '9000.00',
                'area' => 35,
                'photo_path' => 'photos/room8.jpg',
            ],
            [
                'name' => 'Люкс — 4 места',
                'description' => 'Просторная комната люкс для семьи до четырёх гостей.',
                'capacity' => 4,
                'price_per_night' => '12000.00',
                'area' => 50,
                'photo_path' => 'photos/room9.jpg',
            ],
        ];

        foreach ($roomTypes as $roomTypeData) {
            $photoPath = $roomTypeData['photo_path'];
            if (!is_file(public_path($photoPath))) {
                throw new RuntimeException('Не найдена фотография: '.$photoPath);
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
