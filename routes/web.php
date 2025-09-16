<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// SPA catch-all, но НЕ за /storage и /api
Route::get('/{any}', function () {
    return view('welcome'); // или твоята начална страница
})->where('any', '^(?!storage)(?!api).*$');
