<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'code' => 'crib',
                'name' => 'Детская кроватка',
                'description' => 'Предоставление одной детской кроватки на весь период проживания.',
                'price_per_unit' => '1000.00',
            ],
            [
                'code' => 'cleaning',
                'name' => 'Уборка номера',
                'description' => 'Одна дополнительная уборка номера по запросу гостя.',
                'price_per_unit' => '800.00',
            ],
            [
                'code' => 'laundry',
                'name' => 'Прачечная',
                'description' => 'Стирка одной загрузки белья и одежды.',
                'price_per_unit' => '500.00',
            ],
            [
                'code' => 'breakfast',
                'name' => 'Завтраки',
                'description' => 'Завтраки для всех гостей на весь период проживания: со следующего утра после заезда по утро выезда включительно.',
                'price_per_unit' => '600.00',
            ],
            [
                'code' => 'breakfast_dinner',
                'name' => 'Завтраки и ужины',
                'description' => 'Завтраки и ужины для всех гостей на весь период проживания: от ужина в день заезда до завтрака в день выезда.',
                'price_per_unit' => '700.00',
            ],
            [
                'code' => 'meals',
                'name' => 'Трёхразовое питание',
                'description' => 'Завтраки, обеды и ужины для всех гостей. Первый приём пищи — обед в день заезда, последний — завтрак в день выезда.',
                'price_per_unit' => '650.00',
            ],
        ];

        foreach ($services as $service) {
            Service::withTrashed()->updateOrCreate(
                ['code' => $service['code']],
                [
                    'name' => $service['name'],
                    'description' => $service['description'],
                    'price_per_unit' => $service['price_per_unit'],
                ],
            );
        }
    }
}
