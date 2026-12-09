<?php

namespace App\Exceptions;

final class InvalidCredentialsException extends TicketingException
{
    public function __construct(public readonly string $email)
    {
        parent::__construct('Email atau password salah.', ['email' => $email], 401);
    }

    public function errorCode(): string
    {
        return 'INVALID_CREDENTIALS';
    }
}