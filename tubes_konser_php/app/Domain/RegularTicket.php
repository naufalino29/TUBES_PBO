<?php

namespace App\Domain;

use App\Enums\TicketCategory;

class RegularTicket extends Ticket
{
    public function category(): TicketCategory
    {
        return TicketCategory::REGULAR;
    }

    public function calculatePrice(): float
    {
        return $this->basePrice * $this->category()->priceMultiplier();
    }
}
