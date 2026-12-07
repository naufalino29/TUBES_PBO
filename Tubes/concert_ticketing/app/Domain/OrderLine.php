<?php

namespace App\Domain;

final readonly class OrderLine
{
    public function __construct(
        public int $ticketCategoryId,
        public string $name,
        public int $unitPrice,
        public int $quantity,
    ) {}

    public function subtotal(): int
    {
        return $this->unitPrice * $this->quantity;
    }
}