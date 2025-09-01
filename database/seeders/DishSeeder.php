<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $soups = Category::firstWhere('name','Супи')?->id;
        $main  = Category::firstWhere('name','Основни')?->id;
        $desserts  = Category::firstWhere('name','Десерти')?->id;
        $drinks  = Category::firstWhere('name','Безалкохолни напитки')?->id;

        $data = [
            ['category_id'=>$soups,'name'=>'Пилешка супа','price'=>3.50,'menu_type'=>'lunch', 'station' => 'kitchen'],
            ['category_id'=>$main, 'name'=>'Пиле с ориз',  'price'=>6.00,'menu_type'=>'lunch', 'station' => 'kitchen'],
            ['category_id'=>$desserts, 'name'=>'Крем карамел', 'price'=>3.00,'menu_type'=>'regular', 'station' => 'kitchen'],
            ['category_id'=>$main, 'name'=>'Паста Болонезе','price'=>8.90,'menu_type'=>'both', 'station' => 'kitchen'],
            ['category_id'=>$main, 'name'=>'Паста Болонезе','price'=>8.90,'menu_type'=>'both', 'station' => 'kitchen'],
            ['category_id'=>$drinks, 'name'=>'Фанта, Кола, Спрайт','price'=>2.50,'menu_type'=>'regular', 'station' => 'bar'],

        ];

        foreach ($data as $d) Dish::create($d);
    }
}
