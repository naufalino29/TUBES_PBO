<?php

namespace App\Discounts;

use App\Contracts\DiscountInterface;
use InvalidArgumentException;

final class FixedDiscount extends Discount implements DiscountInterface
{
    public function __construct(private readonly int $amount)
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Nominal diskon harus lebih dari 0.');
        }
    }

    protected function computeRaw(int $subtotal): int
    {
        return $this->amount;
    }

    public function label(): string
    {
        return 'Potongan Rp' . number_format($this->amount, 0, ',', '.');
    }
}