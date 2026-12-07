<?php

namespace App\Repositories\Eloquent;

use App\Models\PromoCode;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;

class PromoCodeRepository implements PromoCodeRepositoryInterface
{
    public function findByCode(string $code): ?PromoCode
    {
        return PromoCode::where('code', strtoupper($code))->first();
    }
}