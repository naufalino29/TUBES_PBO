<?php

namespace App\Exceptions;

use RuntimeException;

abstract class TicketingException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly array $context = [],
        private readonly int $httpStatus = 400,
    ) {
        parent::__construct($message);
    }

    abstract public function errorCode(): string;

    public function context(): array
    {
        return $this->context;
    }

    public function httpStatus(): int
    {
        return $this->httpStatus;
    }
}