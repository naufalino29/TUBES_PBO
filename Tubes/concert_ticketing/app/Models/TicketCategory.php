<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketCategory extends Model
{
    protected $fillable = ['concert_id', 'name', 'price', 'quota', 'sold'];

    protected $appends = ['available_stock'];

    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    public function availableStock(): int
    {
        return max(0, (int) $this->quota - (int) $this->sold);
    }

    public function getAvailableStockAttribute(): int
    {
        return $this->availableStock();
    }
}