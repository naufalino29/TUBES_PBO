<?php

namespace App\Repositories\Contracts;

use App\Models\PromoCode;

interface PromoCodeRepositoryInterface
{
    public function findByCode(string $code): ?PromoCode;
}