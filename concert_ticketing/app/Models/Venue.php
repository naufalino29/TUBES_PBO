<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $fillable = ['name', 'city', 'address', 'capacity'];

    public function concerts(): HasMany
    {
        return $this->hasMany(Concert::class);
    }
}