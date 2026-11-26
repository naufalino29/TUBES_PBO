<?php

namespace App\Http;

use App\Domain\Concert;
use App\Services\TicketingService;

class ConcertController
{
    public function __construct(private readonly TicketingService $service) {}

    public function index(): array
    {
        return [200, ['success' => true, 'data' => array_map(fn (Concert $c) => $c->toArray(), $this->service->listConcerts())]];
    }

    public function show(int $id): array
    {
        return [200, ['success' => true, 'data' => $this->service->getConcert($id)->toArray()]];
    }
}
