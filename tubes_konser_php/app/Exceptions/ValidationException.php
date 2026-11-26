<?php

namespace App\Exceptions;

class ValidationException extends ApiException
{
    public function __construct(string $field, string $reason)
    {
        parent::__construct("Input tidak valid: {$reason}", ['field' => $field, 'reason' => $reason], 422);
    }
}
