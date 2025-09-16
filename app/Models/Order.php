<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'table_no',
        'customer_name',
        'notes',
        'status',
        'total_cents',
        'created_by', // ← добавено (или 'user_id' ако така се казва колоната)
    ];

    protected $casts = [
        'total_cents' => 'integer',
    ];

    protected $appends = ['staff_name']; // ← да излиза автоматично в JSON

    // ── Релации ────────────────────────────────────────────────────────────────
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function staff() // сервитьорът, създал поръчката
    {
        // ако колоната ти се казва 'user_id', смени 'created_by' -> 'user_id'
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Помощни ───────────────────────────────────────────────────────────────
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

    public function getStaffNameAttribute(): ?string
    {
        // lazy/eager безопасно — ако не е заредено, ще го до-зареди
        if (!$this->relationLoaded('staff')) {
            $this->load('staff:id,name');
        }
        return optional($this->staff)->name;
    }
}
