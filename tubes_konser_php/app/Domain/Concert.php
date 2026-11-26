<?php

namespace App\Domain;

use App\Enums\TicketCategory;
use DateTimeImmutable;

/** Concert menyusun (composition) Venue dan daftar Ticket; keduanya tidak berdiri sendiri. */
class Concert
{
    /** @var array<string, Ticket> */
    private array $tickets = [];

    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $artist,
        public readonly DateTimeImmutable $date,
        private Venue $venue,
    ) {}

    public function addTicket(TicketCategory $category, float $basePrice, int $quota, int $sold = 0): void
    {
        $this->tickets[$category->value] = $category->createTicket($basePrice, $quota, $sold);
    }

    public function ticketFor(TicketCategory $category): ?Ticket
    {
        return $this->tickets[$category->value] ?? null;
    }

    public function venue(): Venue
    {
        return $this->venue;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'artist' => $this->artist,
            'date' => $this->date->format('Y-m-d H:i'),
            'venue' => $this->venue->toArray(),
            'tickets' => array_values(array_map(fn (Ticket $t) => $t->toArray(), $this->tickets)),
        ];
    }

    public function toStorage(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'artist' => $this->artist,
            'date' => $this->date->format('Y-m-d H:i'),
            'venue' => $this->venue->toArray(),
            'tickets' => array_values(array_map(fn (Ticket $t) => $t->toStorage(), $this->tickets)),
        ];
    }

    public static function fromStorage(array $d): self
    {
        $c = new self($d['id'], $d['name'], $d['artist'], new DateTimeImmutable($d['date']), Venue::fromArray($d['venue']));
        foreach ($d['tickets'] as $t) {
            $c->addTicket(TicketCategory::from($t['category']), (float) $t['base_price'], (int) $t['quota'], (int) $t['sold']);
        }
        return $c;
    }
}
