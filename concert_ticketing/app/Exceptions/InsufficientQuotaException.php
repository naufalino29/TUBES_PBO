<?php

namespace App\Exceptions;

final class InsufficientQuotaException extends TicketingException
{
    public function __construct(
        public readonly int $ticketCategoryId,
        public readonly int $requested,
        public readonly int $available,
    ) {
        parent::__construct(
            "Kuota tiket tidak mencukupi: diminta {$requested}, tersedia {$available}.",
            ['ticket_category_id' => $ticketCategoryId, 'requested' => $requested, 'available' => $available],
            409,
        );
    }

    public function errorCode(): string
    {
        return 'INSUFFICIENT_QUOTA';
    }
}