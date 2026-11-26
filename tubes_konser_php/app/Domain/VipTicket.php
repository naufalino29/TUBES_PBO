<?php

namespace App\Domain;

use App\Enums\TicketCategory;

class VipTicket extends Ticket
{
    public const FACILITY_FEE = 150000.0; // meet & greet + merchandise

    public function category(): TicketCategory
    {
        return TicketCategory::VIP;
    }

    public function calculatePrice(): float
    {
        return $this->basePrice * $this->category()->priceMultiplier() + self::FACILITY_FEE;
    }
}
