<?php

namespace App\Exceptions;

final class AccessDeniedException extends TicketingException
{
    public function __construct(
        public readonly string $requiredRole,
        public readonly string $actualRole,
    ) {
        parent::__construct(
            "Akses ditolak: endpoint ini khusus {$requiredRole}.",
            ['required_role' => $requiredRole, 'actual_role' => $actualRole],
            403,
        );
    }

    public function errorCode(): string
    {
        return 'ACCESS_DENIED';
    }
}