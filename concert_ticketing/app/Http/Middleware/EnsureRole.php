<?php

namespace App\Http\Middleware;

use App\Exceptions\AccessDeniedException;
use App\Models\Admin;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $account = $request->user();

        $actual = match (true) {
            $account instanceof Admin => 'admin',
            $account instanceof User => 'user',
            default => 'guest',
        };

        if ($actual !== $role) {
            throw new AccessDeniedException($role, $actual);
        }

        return $next($request);
    }
}