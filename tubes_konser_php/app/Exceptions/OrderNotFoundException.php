<?php

namespace App\Exceptions;

class OrderNotFoundException extends ApiException
{
    public function __construct(public readonly int $orderId)
    {
        parent::__construct("Pesanan dengan ID {$orderId} tidak ditemukan.", ['order_id' => $orderId], 404);
    }
}
