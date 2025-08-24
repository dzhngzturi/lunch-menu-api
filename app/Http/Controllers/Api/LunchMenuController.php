<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;


class LunchMenuController extends Controller
{
     public function index()
    {
      
      $menu = Category::select('id','name')
            ->with([
                'dishes' => function ($q) {
                    $q->select('id','category_id','name','description','price','image')
                      ->orderBy('id', 'asc');
                }
            ])
            ->orderBy('id', 'asc')
            ->get();

        return response()->json(['data' => $menu]);
    }
}
