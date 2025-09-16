<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;


class LunchMenuController extends Controller
{
     public function index()
    {
      
        $cats = Category::query()
        ->select('id', 'name', 'image')                 // ВАЖНО
        ->with(['dishes' => function ($q) {
            $q->select('id', 'category_id', 'name', 'description', 'price', 'image');  // ВАЖНО
        }])
        ->orderBy('name')
        ->get();

        // Ако НЕ си добавил $appends = ['image_url'] в модела:
        $cats->each->append('image_url');                   // добавя атрибута към JSON
        $cats->each(function ($c) {
            $c->dishes->each->append('image_url');          // ако имаш accessor и за Dish
        });

        return response()->json(['data' => $cats]);
    }
}
