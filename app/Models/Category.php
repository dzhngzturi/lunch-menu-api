<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;   // <-- ВАЖНО

class Category extends Model
{
    protected $fillable = ['name', 'image', 'sort_order'];
    protected $appends  = ['image_url'];

    public function dishes()
    {
        return $this->hasMany(Dish::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
        // алтернатива без фасадата:
        // return $this->image ? url('storage/'.$this->image) : null;
    }
}
