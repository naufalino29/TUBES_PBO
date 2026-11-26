<?php

namespace App\Enums;

use App\Domain\RegularTicket;
use App\Domain\Ticket;
use App\Domain\VipTicket;

/** Enum berperilaku: punya label, pengali harga, dan factory pembuat Ticket. */
enum TicketCategory: string
{
    case REGULAR = 'regular';
    case VIP = 'vip';

    public function label(): string
    {
        return match ($this) {
            self::REGULAR => 'Tiket Regular',
            self::VIP => 'Tiket VIP',
        };
    }

    public function priceMultiplier(): float
    {
        return match ($this) {
            self::REGULAR => 1.0,
            self::VIP => 2.5,
        };
    }

    public function createTicket(float $basePrice, int $quota, int $sold = 0): Ticket
    {
        return match ($this) {
            self::REGULAR => new RegularTicket($basePrice, $quota, $sold),
            self::VIP => new VipTicket($basePrice, $quota, $sold),
        };
    }
}
