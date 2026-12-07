<?php

namespace App\Models;

use App\Enums\ConcertStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Concert extends Model
{
    protected $fillable = ['venue_id', 'title', 'artist', 'description', 'concert_date', 'status'];

    protected function casts(): array
    {
        return ['concert_date' => 'datetime', 'status' => ConcertStatus::class];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function ticketCategories(): HasMany
    {
        return $this->hasMany(TicketCategory::class);
    }
}