<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $salads = Category::firstWhere('name','Салати')?->id;
        $warm_appetizer = Category::firstWhere('name','Топли мезета')?->id;
        $main_chicken = Category::firstWhere('name','Пилешки основни ястия')?->id;
        $main  = Category::firstWhere('name','Основни')?->id;
        $grills = Category::firstWhere('name','Скара')?->id;
        $garnishes = Category::firstWhere('name','Гарнитури')?->id;
        $dry_appetizer = Category::firstWhere('name','Сухи мезета')?->id;
        $nuts = Category::firstWhere('name','Ядки')?->id;
        $desserts  = Category::firstWhere('name','Десерти')?->id;
        $soups = Category::firstWhere('name','Супи')?->id;
        $hotdrinks  = Category::firstWhere('name','Топли напитки')?->id;
        $colddrinks  = Category::firstWhere('name','Студени напитки')?->id;
        $softdrinks  = Category::firstWhere('name','Безалкохолни напитки')?->id;
        $beers  = Category::firstWhere('name','Бири')?->id;
        $whiskey = Category::firstWhere('name','Уиски')?->id;
        $vodka = Category::firstWhere('name','Водка')?->id;
        $rakia = Category::firstWhere('name','Ракия')?->id;
        $otherdrinks = Category::firstWhere('name','Други алкохолни напитки')?->id;

        $data = [
            ['category_id'=>$salads, 'name'=>'Шопска салата', 'price'=>6.50, 'menu_type'=>'both', 'station' => 'kitchen', 'image' => 'meals/shopska-salata.jpg',],
            ['category_id'=>$warm_appetizer, 'name'=>'Пилешки хапки с корнфлейкс',  'price'=>8.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/pileshki-pruchici.jpeg'],
            ['category_id'=>$main_chicken, 'name'=>'Пилешки късчета',  'price'=>10.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/pileshki-kuscheta.jpeg'],
            ['category_id'=>$main, 'name'=>'Свинско каре',  'price'=>15.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/pileshka-parjola.jpg'],
            ['category_id'=>$grills, 'name'=>'Пилешка пържола',  'price'=>7.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/svinsko-kare.png'],
            ['category_id'=>$garnishes, 'name'=>'Домати и краставици',  'price'=>3.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/domati-krastavici.jpg'],
            ['category_id'=>$garnishes, 'name'=>'Пържени картофи',  'price'=>4.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/purjeni-kartofi.jpg'],
            ['category_id'=>$garnishes, 'name'=>'Пържени картофи със сирене',  'price'=>5.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/purjeni-kartofi-sirene.jpg'],
            ['category_id'=>$garnishes, 'name'=>'Пикантни картофи със сирене',  'price'=>4.50,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/pikantni-kartofi.jpg'],
            ['category_id'=>$garnishes, 'name'=>'Варени картофи',  'price'=>3.50,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/vareni-kartofi.jpg'],
            ['category_id'=>$dry_appetizer, 'name'=>'Сирене натюр',  'price'=>4.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/sirene.png'],
            ['category_id'=>$dry_appetizer, 'name'=>'Кашкавал натюр',  'price'=>4.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/kashkaval.png'],
            ['category_id'=>$dry_appetizer, 'name'=>'Филе Елена',  'price'=>12.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/file-elena.png'],
            ['category_id'=>$dry_appetizer, 'name'=>'Луканка',  'price'=>10.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/lukanka.jpg'],
            ['category_id'=>$dry_appetizer, 'name'=>'Суджук',  'price'=>12.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/sudjuk.jpg'],
            ['category_id'=>$dry_appetizer, 'name'=>'Пастърма',  'price'=>12.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/pasturma.jpg'],
            ['category_id'=>$nuts, 'name'=>'Бадем',  'price'=>7.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/badem.jpg'],
            ['category_id'=>$soups, 'name'=>'Пилешка супа', 'price'=>4.50, 'menu_type'=>'both', 'station' => 'kitchen', 'image' => 'meals/supa.jpg',],
            ['category_id'=>$soups, 'name'=>'Супа топчета', 'price'=>4.50, 'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/supa-topcheta.jpg'],
            ['category_id'=>$soups, 'name'=>'Шкембе чорба', 'price'=>6.00, 'menu_type'=>'regular',  'station' => 'kitchen', 'image' => 'meals/shkembe-chorba.jpg'],
            ['category_id'=>$soups, 'name'=>'Леща', 'price'=>3.00, 'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/leshta.jpg'],
            ['category_id'=>$desserts, 'name'=>'Крем карамел', 'price'=>4.00,'menu_type'=>'both', 'station' => 'kitchen', 'image' => 'meals/krem-karamel.jpeg'],
            ['category_id'=>$desserts, 'name'=>'Мляко с ориз', 'price'=>4.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/mlqko-oriz.jpeg'],
            ['category_id'=>$desserts, 'name'=>'Мелба', 'price'=>4.00,'menu_type'=>'regular', 'station' => 'kitchen', 'image' => 'meals/melba.png'],
            ['category_id'=>$hotdrinks, 'name'=>'Кафе Vergnano','price'=>1.70,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Нескафе 3в1','price'=>1.50,'description'=>'80мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Капучино','price'=>2.50,'description'=>'150мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Горещ шоколад','price'=>2.50,'description'=>'150мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Мляко с какао','price'=>2.50,'description'=>'150мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Билков чай','price'=>1.20,'description'=>'150мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Плодов чай','price'=>1.20,'description'=>'150мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Каничка мляко','price'=>0.60,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Сметана бита','price'=>0.50,'description'=>'5гр','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Сметана суха','price'=>0.30,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$hotdrinks, 'name'=>'Мед','price'=>0.15,'description'=>'15гр','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Кока Кола','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Фанта портокал','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Фанта лимон','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Спрайт','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Швепс сода','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Швепс мандарина','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Швепс битер лимон','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Швепс тоник','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Швепс розов тоник','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Натурален сок Cappy','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Студен чай','price'=>2.80,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Минерална вода Банкя (Малка)','price'=>2.00,'description'=>'330мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Минерална вода Банкя (Голяма)','price'=>3.00,'description'=>'1л','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$softdrinks, 'name'=>'Ред бул','price'=>4.00,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$colddrinks, 'name'=>'Лимонада','price'=>3.80,'description'=>'350мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$colddrinks, 'name'=>'Фрапе бяло','price'=>3.50,'description'=>'350мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$colddrinks, 'name'=>'Фрапе черно','price'=>3.50,'description'=>'350мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$colddrinks, 'name'=>'Айрян','price'=>2.20,'description'=>'250мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$colddrinks, 'name'=>'Айрян','price'=>4.00,'description'=>'1л','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$beers, 'name'=>'Бургаско','price'=>4.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$beers, 'name'=>'Старопрамен','price'=>4.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$beers, 'name'=>'Corona','price'=>4.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$beers, 'name'=>'Стела безалкохолна','price'=>4.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Bushmills','price'=>5.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Chivas Regal 12','price'=>6.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Dimple 15','price'=>9.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Jack Daniels','price'=>7.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Jim Beam','price'=>5.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Johnnie Walker','price'=>5.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Johnnie Walker 12','price'=>8.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$whiskey, 'name'=>'Paddy','price'=>6.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$vodka, 'name'=>'Finlandia','price'=>5.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$vodka, 'name'=>'Flirt','price'=>3.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$vodka, 'name'=>'Savoy','price'=>3.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$vodka, 'name'=>'Руски стандарт','price'=>4.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$rakia, 'name'=>'Аристократ','price'=>6.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$rakia, 'name'=>'Бургас 63','price'=>5.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$rakia, 'name'=>'Карнобатска мускатова','description'=>'50мл','price'=>3.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$rakia, 'name'=>'Кехлибар','price'=>3.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$rakia, 'name'=>'Бургаска мускатова','description'=>'50мл','price'=>5.00,'menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Джин Beefeater','price'=>5.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Джин Beefeater (Pink)','price'=>5.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Джин Savoy','price'=>3.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Джин Savoy (Pink)','price'=>3.50,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Узо Пломари','price'=>3.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            ['category_id'=>$otherdrinks, 'name'=>'Узо Паралия','price'=>3.00,'description'=>'50мл','menu_type'=>'regular', 'station' => 'bar'],
            
        ];

        foreach ($data as $d) Dish::create($d);
    }
}
