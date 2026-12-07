<?php

namespace App\Discounts;

abstract class Discount
{
    /** Hasil dijamin tidak negatif dan tidak melebihi subtotal. */
    final public function discountAmount(int $subtotal): int
    {
        return max(0, min($this->computeRaw($subtotal), $subtotal));
    }

    abstract protected function computeRaw(int $subtotal): int;

    abstract public function label(): string;
}