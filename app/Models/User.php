<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Полета, които могат да се попълват масово
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',   // <- важно
    ];

    /**
     * Скриваме при сериализация
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Кастове
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',  // <- важно (true/false)
        ];
    }
}
