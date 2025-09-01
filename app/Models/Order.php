<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'table_no', 'customer_name', 'notes',
        'status', 'total_cents',
    ];

    protected $casts = [
        'total_cents' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // помощни
    public function getTotalAttribute(): float
    {
        return $this->total_cents / 100;
    }

    public function recalcTotal(): void
    {
        $sum = $this->items->sum(fn ($i) => $i->price_cents * $i->qty);
        $this->total_cents = (int) $sum;
        $this->save();
    }
}
