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
        'station'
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

    protected $casts = [
        'menu_type' => MenuType::class,
    ];

    public function scopeStation($q, string $station)
    {
        return $q->where('station', $station);
    }
    
}
