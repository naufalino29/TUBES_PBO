<?php

namespace App\Exceptions;

use App\Enums\TicketCategory;

class TicketSoldOutException extends ApiException
{
    public function __construct(
        public readonly TicketCategory $category,
        public readonly int $requested,
        public readonly int $available,
    ) {
        parent::__construct(
            "Stok {$category->label()} tidak cukup: diminta {$requested}, tersisa {$available}.",
            ['category' => $category->value, 'requested' => $requested, 'available' => $available],
            409,
        );
    }
}
