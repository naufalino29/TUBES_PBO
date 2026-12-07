<?php

namespace App\Repositories\Eloquent;

use App\Enums\ConcertStatus;
use App\Models\Concert;
use App\Repositories\Contracts\ConcertRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ConcertRepository implements ConcertRepositoryInterface
{
    public function all(array $filters = []): Collection
    {
        return Concert::query()
            ->with(['venue', 'ticketCategories'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['city'] ?? null, fn ($q, $c) => $q->whereHas('venue', fn ($v) => $v->where('city', $c)))
            ->orderBy('concert_date')
            ->get();
    }

    public function findById(int $id): ?Concert
    {
        return Concert::with(['venue', 'ticketCategories'])->find($id);
    }

    public function create(array $data): Concert
    {
        $concert = Concert::create(array_merge(['status' => ConcertStatus::DRAFT->value], $data));

        return $concert->load(['venue', 'ticketCategories']);
    }

    public function update(Concert $concert, array $data): Concert
    {
        $concert->update($data);

        return $concert->fresh(['venue', 'ticketCategories']);
    }

    public function delete(Concert $concert): void
    {
        $concert->delete();
    }
}