<?php

namespace App\Exceptions;

final class AdminRegistrationClosedException extends TicketingException
{
    public function __construct(public readonly string $reason)
    {
        parent::__construct("Registrasi admin ditutup: {$reason}", ['reason' => $reason], 403);
    }

    public function errorCode(): string
    {
        return 'ADMIN_REGISTRATION_CLOSED';
    }
}