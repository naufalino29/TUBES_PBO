<?php

namespace App\Domain;

class Venue
{
    public function __construct(
        public readonly string $name,
        public readonly string $city,
        public readonly int $capacity,
    ) {}

    public function toArray(): array
    {
        return ['name' => $this->name, 'city' => $this->city, 'capacity' => $this->capacity];
    }

    public static function fromArray(array $d): self
    {
        return new self($d['name'], $d['city'], (int) $d['capacity']);
    }
}
