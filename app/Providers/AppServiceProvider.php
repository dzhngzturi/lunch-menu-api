<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Анти brute-force: до 5 опита/мин по IP и по e-mail
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->input('email');

            return [
                Limit::perMinute(5)->by('ip:'.$request->ip())
                    ->response(fn () => response()->json([
                        'message' => 'Твърде много опити за вход. Опитайте отново след малко.'
                    ], 429)),

                Limit::perMinute(5)->by('email:'.mb_strtolower($email))
                    ->response(fn () => response()->json([
                        'message' => 'Твърде много опити за вход. Опитайте отново след малко.'
                    ], 429)),
            ];
        });
    }
}
