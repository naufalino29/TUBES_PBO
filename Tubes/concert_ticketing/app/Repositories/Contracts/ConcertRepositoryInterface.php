<?php

namespace App\Repositories\Contracts;

use App\Models\Concert;
use Illuminate\Database\Eloquent\Collection;

interface ConcertRepositoryInterface
{
    public function all(array $filters = []): Collection;
    public function findById(int $id): ?Concert;
    public function create(array $data): Concert;
    public function update(Concert $concert, array $data): Concert;
    public function delete(Concert $concert): void;
}