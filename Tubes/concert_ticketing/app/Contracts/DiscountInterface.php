<?php

namespace App\Contracts;

interface DiscountInterface
{
    /** Nilai potongan (Rp) untuk subtotal tertentu. */
    public function discountAmount(int $subtotal): int;

    public function label(): string;
}