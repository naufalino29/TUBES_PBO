<?php

namespace App\Domain;

use App\Contracts\DiscountInterface;
use App\Discounts\NoDiscount;
use InvalidArgumentException;

final class OrderDraft
{
    /** @var OrderLine[] */
    private array $lines = [];

    private DiscountInterface $discount;

    public function __construct()
    {
        $this->discount = new NoDiscount();
    }

    public function addLine(int $categoryId, string $name, int $unitPrice, int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah tiket minimal 1.');
        }

        // OrderLine dibuat di dalam OrderDraft: tidak ada tanpa induknya
        $this->lines[] = new OrderLine($categoryId, $name, $unitPrice, $quantity);
    }

    public function applyDiscount(DiscountInterface $discount): void
    {
        $this->discount = $discount;
    }

    /** @return OrderLine[] */
    public function lines(): array
    {
        return $this->lines;
    }

    public function subtotal(): int
    {
        return array_sum(array_map(fn (OrderLine $l) => $l->subtotal(), $this->lines));
    }

    public function discountAmount(): int
    {
        return $this->discount->discountAmount($this->subtotal());
    }

    public function total(): int
    {
        return $this->subtotal() - $this->discountAmount();
    }
}