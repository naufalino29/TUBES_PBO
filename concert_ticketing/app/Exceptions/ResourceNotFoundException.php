<?php

namespace App\Exceptions;

final class ResourceNotFoundException extends TicketingException
{
    public function __construct(
        public readonly string $resource,
        public readonly int $id,
    ) {
        parent::__construct(
            "{$resource} dengan ID {$id} tidak ditemukan.",
            ['resource' => $resource, 'id' => $id],
            404,
        );
    }

    public function errorCode(): string
    {
        return 'RESOURCE_NOT_FOUND';
    }
}