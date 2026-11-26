<?php

namespace App\Contracts;

/** Interface kontrak: diimplementasikan Ticket (dan turunannya), OrderItem, dan Order. */
interface Priceable
{
    public function calculatePrice(): float;
}
