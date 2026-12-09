<?php

namespace App\Exceptions;

final class InvalidPromoCodeException extends TicketingException
{
    public function __construct(
        public readonly string $promoCode,
        public readonly string $reason,
    ) {
        parent::__construct(
            "Kode promo '{$promoCode}' tidak valid: {$reason}",
            ['code' => $promoCode, 'reason' => $reason],
            422,
        );
    }

    public function errorCode(): string
    {
        return 'INVALID_PROMO_CODE';
    }
}