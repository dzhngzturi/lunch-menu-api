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

        // 2) Админ потребител (updateOrCreate -> без дублиране)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'), // смени по-късно!
                'is_admin' => true,
            ]
        );

        // (опционално) нормален потребител за тест
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Normal User',
                'password' => Hash::make('user123'),
                'is_admin' => false,
            ]
        );
    }
}
