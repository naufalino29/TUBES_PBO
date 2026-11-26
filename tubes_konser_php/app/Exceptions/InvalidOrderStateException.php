<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidOrderStateException extends ApiException
{
    public function __construct(
        public readonly int $orderId,
        public readonly OrderStatus $from,
        public readonly OrderStatus $to,
    ) {
        parent::__construct(
            "Pesanan #{$orderId} tidak dapat diubah dari {$from->value} ke {$to->value}.",
            ['order_id' => $orderId, 'from' => $from->value, 'to' => $to->value],
            422,
        );
    }
}
