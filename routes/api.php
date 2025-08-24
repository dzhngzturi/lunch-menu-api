<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LunchMenuController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DishController;

// CRUD
Route::apiResource('categories', CategoryController::class);
Route::apiResource('dishes', DishController::class);

// Публично меню (категории + ястия)
Route::get('menu', [LunchMenuController::class, 'index']);
