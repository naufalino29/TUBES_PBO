<?php

namespace App\Exceptions;

use RuntimeException;

/** Dasar semua custom exception: membawa HTTP status & data konteks, dirender sebagai JSON. */
abstract class ApiException extends RuntimeException
{
    public function __construct(string $message, private readonly array $context = [], private readonly int $statusCode = 400)
    {
        parent::__construct($message);
    }

    public function context(): array
    {
        return $this->context;
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    public function toArray(): array
    {
        return ['success' => false, 'message' => $this->getMessage(), 'data' => $this->context];
    }
}
