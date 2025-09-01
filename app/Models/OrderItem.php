<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 
        'dish_id',
        'name', 
        'price_cents',
        'qty',
        'station', 
        'status', 
        'note',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'qty'         => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function dish()
    {
        return $this->belongsTo(Dish::class);
    }

    // помощни
    public function getPriceAttribute(): float
    {
        return $this->price_cents / 100;
    }

    public function getSubtotalCentsAttribute(): int
    {
        return $this->price_cents * $this->qty;
    }

    public function getSubtotalAttribute(): float
    {
        return $this->subtotal_cents / 100;
    }
}
