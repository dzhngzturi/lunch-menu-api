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
            ['email' => 'bgfoodson@gmail.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('bgfoodson16092025.'), // смени по-късно!
                'role'     => 'admin',
                'is_active' => true,
            ]
        );

    }
}
