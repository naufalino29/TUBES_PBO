<?php

namespace App\Discounts;

use App\Contracts\DiscountInterface;

final class NoDiscount extends Discount implements DiscountInterface
{
    protected function computeRaw(int $subtotal): int
    {
        return 0;
    }

    public function label(): string
    {
        return 'Tanpa diskon';
    }
}