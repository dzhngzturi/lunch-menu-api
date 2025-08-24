<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Първо пълним домейна: категории и ястия
        $this->call([
            CategorySeeder::class,
            DishSeeder::class,
        ]);

        // Опционално: създай си и един админ/тест потребител
        User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@example.com',
            // Ако искаш изрично парола:
            // 'password' => bcrypt('admin123'),
            // Иначе фабриката ще сложи 'password' по подразбиране.
        ]);
    }
}
