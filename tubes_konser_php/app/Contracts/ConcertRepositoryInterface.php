<?php

namespace App\Contracts;

use App\Domain\Concert;

interface ConcertRepositoryInterface
{
    /** @return Concert[] */
    public function all(): array;

    public function find(int $id): ?Concert;

    public function save(Concert $concert): void;
}
