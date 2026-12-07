<?php

namespace App\Exceptions;

final class InvalidPromoCodeException extends TicketingException
{
    public function __construct(
        public readonly string $code,
        public readonly string $reason,
    ) {
        parent::__construct(
            "Kode promo '{$code}' tidak valid: {$reason}",
            ['code' => $code, 'reason' => $reason],
            422,
        );
    }

    public function errorCode(): string
    {
        return 'INVALID_PROMO_CODE';
    }
}