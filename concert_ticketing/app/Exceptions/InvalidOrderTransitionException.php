<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

final class InvalidOrderTransitionException extends TicketingException
{
    public function __construct(
        public readonly OrderStatus $from,
        public readonly OrderStatus $to,
    ) {
        parent::__construct(
            "Order berstatus '{$from->value}' tidak dapat diubah menjadi '{$to->value}'.",
            ['from' => $from->value, 'to' => $to->value],
            422,
        );
    }

    public function errorCode(): string
    {
        return 'INVALID_ORDER_TRANSITION';
    }
}