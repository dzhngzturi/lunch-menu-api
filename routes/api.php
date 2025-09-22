<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LunchMenuController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DishController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\MediaController; 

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
| Защитени API маршрути (изискват Sanctum токен + активен акаунт)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum','active'])->group(function () { 
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('logout-all', [AuthController::class, 'logoutAll']);

    // ==== Orders ====
    Route::middleware('role:admin,staff')->group(function () {
        Route::get   ('orders',                     [OrderController::class, 'index']);
        Route::post  ('orders',                     [OrderController::class, 'store']);
        Route::patch ('orders/{order}/status',      [OrderController::class, 'updateStatus']);
        Route::patch ('orders/items/{item}/status', [OrderController::class, 'updateItemStatus']);
        Route::post  ('orders/{order}/items',       [OrderController::class, 'storeItem']);
        Route::patch ('orders/items/{item}',        [OrderController::class, 'updateItem']);  // qty/note
        Route::delete('orders/items/{item}',        [OrderController::class, 'destroyItem']); // delete line
    });

    Route::middleware('role:admin')->group(function () {
        Route::delete('orders/{order}', [OrderController::class, 'destroy']);
    });

    // ==== Admin-only CRUD ====
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('dishes',     DishController::class)    ->except(['index', 'show']);
        Route::get('images/{dir}', [MediaController::class, 'index']);                 // /api/images/meals
        Route::get('media/meals', [MediaController::class, 'index'])->defaults('dir', 'meals'); // /api/media/meals
        Route::post('dishes/reorder', [DishController::class, 'reorder']);
        Route::post('categories/reorder', [CategoryController::class, 'reorder']);

        // ==== Staff (admin only) ==== 👇 НОВО
        Route::get   ('staff',         [StaffController::class, 'index']);
        Route::post  ('staff',         [StaffController::class, 'store']);
        Route::get   ('staff/{user}',  [StaffController::class, 'show']);
        Route::patch ('staff/{user}',  [StaffController::class, 'update']);
        Route::delete('staff/{user}',  [StaffController::class, 'destroy']); // деактивира
    });
});
