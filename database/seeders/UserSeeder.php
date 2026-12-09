<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Анна Иванова', 'email' => 'anna@example.com', 'phone' => '+70000000001'],
            ['name' => 'Борис Петров', 'email' => 'boris@example.com', 'phone' => '+70000000002'],
            ['name' => 'Вера Смирнова', 'email' => 'vera@example.com', 'phone' => '+70000000003'],
            ['name' => 'Глеб Соколов', 'email' => 'gleb@example.com', 'phone' => '+70000000004'],
            ['name' => 'Дарья Кузнецова', 'email' => 'darya@example.com', 'phone' => '+70000000005'],
            ['name' => 'Елена Попова', 'email' => 'elena@example.com', 'phone' => '+70000000006'],
            ['name' => 'Игорь Васильев', 'email' => 'igor@example.com', 'phone' => '+70000000007'],
            ['name' => 'Михаил Новиков', 'email' => 'mikhail@example.com', 'phone' => '+70000000008'],
            ['name' => 'Наталья Морозова', 'email' => 'natalia@example.com', 'phone' => '+70000000009'],
            ['name' => 'Олег Волков', 'email' => 'oleg@example.com', 'phone' => '+70000000010'],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'phone' => $userData['phone'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles(['user']);
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'admin',
                'phone' => '+70000000011',
                'password' => Hash::make('admin123'),
            ]
        );

        $admin->syncRoles(['admin']);
    }
}
