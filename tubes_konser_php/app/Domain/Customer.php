<?php

namespace App\Domain;

class Customer
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
    ) {}

    public function toArray(): array
    {
        return ['name' => $this->name, 'email' => $this->email];
    }

    public static function fromArray(array $d): self
    {
        return new self($d['name'], $d['email']);
    }
}
