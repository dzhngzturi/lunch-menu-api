<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Салати', 'image' => 'categories/shopska-salata.jpg'],
            ['name' => 'Топли мезета', 'image' => 'categories/pileshki-pruchici.jpeg'],
            ['name' => 'Пилешки основни ястия', 'image' => 'categories/pileshki-kuscheta.jpeg'],
            ['name' => 'Основни', 'image' => 'categories/mains.jpg'],
            ['name' => 'Скара', 'image' => 'categories/svinsko-kare.png'],
            ['name' => 'Гарнитури', 'image' => 'categories/purjeni-kartofi-sirene.jpg'],
            ['name' => 'Сухи мезета', 'image' => 'categories/kashkaval.png'],
            ['name' => 'Ядки', 'image' => 'categories/badem.jpg'],
            ['name' => 'Десерти', 'image' => 'categories/desserts.png'],
            ['name' => 'Супи', 'image' => 'categories/soups.jpg'],
            ['name' => 'Топли напитки', 'image' => 'categories/hotdrinks.jpeg'],
            ['name' => 'Студени напитки', 'image' => 'categories/colddrinks.png'],
            ['name' => 'Безалкохолни напитки', 'image' => 'categories/hotdrinks.jpeg'],
            ['name' => 'Бири', 'image' => 'categories/beers.png'],
            ['name' => 'Уиски', 'image' => 'categories/whiskey.png'],
            ['name' => 'Водка', 'image' => 'categories/vodka.png'],
            ['name' => 'Ракия', 'image' => 'categories/rakia.png'],
            ['name' => 'Други алкохолни напитки', 'image' => 'categories/otherdrinks.png'],
        ];

        foreach ($categories as $c) {
            Category::updateOrCreate(['name' => $c['name']], $c);
        }
    }
}
