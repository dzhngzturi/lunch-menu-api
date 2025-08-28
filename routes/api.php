<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LunchMenuController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DishController;

/*
|--------------------------------------------------------------------------
| Публични API маршрути
|--------------------------------------------------------------------------
| Без токен — само четене.
*/
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{category}', [CategoryController::class, 'show']);

Route::get('dishes', [DishController::class, 'index']);
Route::get('dishes/{dish}', [DishController::class, 'show']);

Route::get('menu', [LunchMenuController::class, 'index']);

// Login (връща Sanctum токен)
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');


/*
|--------------------------------------------------------------------------
| Защитени API маршрути (изискват Sanctum токен)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);          // ← добави това

    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('logout-all', [AuthController::class, 'logoutAll']);

    Route::middleware('is.admin')->group(function () {
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('dishes', DishController::class)->except(['index', 'show']);
    });
});
