<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $roomsByType = [
            'Эконом — 1 место' => ['101', '102', '103'],
            'Эконом — 2 места' => ['201', '202', '203'],
            'Эконом — 4 места' => ['401', '402', '403'],
            'Комфорт — 1 место' => ['111', '112', '113'],
            'Комфорт — 2 места' => ['211', '212', '213'],
            'Комфорт — 4 места' => ['411', '412', '413'],
            'Люкс — 1 место' => ['121', '122', '123'],
            'Люкс — 2 места' => ['221', '222', '223'],
            'Люкс — 4 места' => ['421', '422', '423'],
        ];

        foreach ($roomsByType as $typeName => $roomNumbers) {
            $roomType = RoomType::where('name', $typeName)->firstOrFail();

            foreach ($roomNumbers as $index => $number) {
                Room::updateOrCreate(
                    ['number' => $number],
                    [
                        'room_type_id' => $roomType->id,
                        'floor' => $index + 1,
                    ]
                );
            }
        }
    }
}
