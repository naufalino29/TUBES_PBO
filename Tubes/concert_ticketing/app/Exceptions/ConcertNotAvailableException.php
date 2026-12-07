<?php

namespace App\Exceptions;

use App\Enums\ConcertStatus;

final class ConcertNotAvailableException extends TicketingException
{
    public function __construct(
        public readonly int $concertId,
        public readonly ConcertStatus $status,
    ) {
        parent::__construct(
            "Konser #{$concertId} tidak dapat dibeli (status: {$status->label()}).",
            ['concert_id' => $concertId, 'status' => $status->value],
            422,
        );
    }

    public function errorCode(): string
    {
        return 'CONCERT_NOT_AVAILABLE';
    }
}