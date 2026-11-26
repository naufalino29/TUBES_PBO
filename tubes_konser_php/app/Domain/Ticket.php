<?php

namespace App\Domain;

use App\Contracts\Priceable;
use App\Enums\TicketCategory;
use App\Exceptions\TicketSoldOutException;

/** Induk hierarki pewarisan: RegularTicket & VipTicket. */
abstract class Ticket implements Priceable
{
    public function __construct(
        protected float $basePrice,
        protected int $quota,
        protected int $sold = 0,
    ) {}

    abstract public function category(): TicketCategory;

    abstract public function calculatePrice(): float;

    public function available(): int
    {
        return $this->quota - $this->sold;
    }

    public function reserve(int $quantity): void
    {
        if ($quantity > $this->available()) {
            throw new TicketSoldOutException($this->category(), $quantity, $this->available());
        }
        $this->sold += $quantity;
    }

    public function release(int $quantity): void
    {
        $this->sold = max(0, $this->sold - $quantity);
    }

    public function toArray(): array
    {
        return [
            'category' => $this->category()->value,
            'label' => $this->category()->label(),
            'price' => $this->calculatePrice(),
            'quota' => $this->quota,
            'sold' => $this->sold,
            'available' => $this->available(),
        ];
    }

    /** Bentuk untuk penyimpanan (harga dasar, bukan harga akhir). */
    public function toStorage(): array
    {
        return [
            'category' => $this->category()->value,
            'base_price' => $this->basePrice,
            'quota' => $this->quota,
            'sold' => $this->sold,
        ];
    }
}
