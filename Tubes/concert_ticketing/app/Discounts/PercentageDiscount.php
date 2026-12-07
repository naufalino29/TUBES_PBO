<?php

namespace App\Discounts;

use App\Contracts\DiscountInterface;
use InvalidArgumentException;

final class PercentageDiscount extends Discount implements DiscountInterface
{
    public function __construct(private readonly int $percent)
    {
        if ($percent < 1 || $percent > 100) {
            throw new InvalidArgumentException('Persentase diskon harus antara 1 dan 100.');
        }
    }

    protected function computeRaw(int $subtotal): int
    {
        return intdiv($subtotal * $this->percent, 100);
    }

    public function label(): string
    {
        return "Diskon {$this->percent}%";
    }
}