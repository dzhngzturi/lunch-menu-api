<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\MenuType;

class Dish extends Model
{
    // use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'menu_type',
        'station',
        'sort_order',
    ];

    // По подразбиране
    protected $attributes = [
        'menu_type'  => 'regular',
        'sort_order' => 0,
    ];

    // ще излиза автоматично в JSON
    protected $appends = ['image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    // Ако enum-ът ти е коректен (regular|lunch|both)
    protected $casts = [
        'menu_type' => MenuType::class,
    ];

    public function scopeStation($q, string $station)
    {
        return $q->where('station', $station);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    // (по желание) гарантира sort_order при създаване
    /*
    protected static function booted()
    {
        static::creating(function (Dish $dish) {
            if (is_null($dish->sort_order)) {
                $dish->sort_order = (int) static::max('sort_order') + 1;
            }
        });
    }
    */
}
