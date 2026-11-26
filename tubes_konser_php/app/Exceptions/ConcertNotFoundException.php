<?php

namespace App\Exceptions;

class ConcertNotFoundException extends ApiException
{
    public function __construct(public readonly int $concertId)
    {
        parent::__construct("Konser dengan ID {$concertId} tidak ditemukan.", ['concert_id' => $concertId], 404);
    }
}
