<?php

namespace App\Domain;

use App\Contracts\Priceable;
use App\Enums\TicketCategory;

class OrderItem implements Priceable
{
    public function __construct(
        public readonly TicketCategory $category,
        public readonly int $quantity,
        public readonly float $unitPrice,
    ) {}

    public function calculatePrice(): float
    {
        return $this->unitPrice * $this->quantity;
    }

    public function toArray(): array
    {
        return [
            'category' => $this->category->value,
            'quantity' => $this->quantity,
            'unit_price' => $this->unitPrice,
            'subtotal' => $this->calculatePrice(),
        ];
    }
}
