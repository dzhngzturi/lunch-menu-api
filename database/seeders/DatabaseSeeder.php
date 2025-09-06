<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Домейн данни
        $this->call([
            CategorySeeder::class,
            DishSeeder::class,
        ]);

        // 2) Админ потребител
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'), // смени по-късно!
                'role'     => 'admin',
                'is_active' => true,
            ]
        );

        // 3) Служител (staff)
        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name'     => 'Staff User',
                'password' => Hash::make('staff123'),
                'role'     => 'staff',
            ]
        );

    }
}
