<?php

namespace App\Repositories\Eloquent;

use App\Models\TicketCategory;
use App\Repositories\Contracts\TicketCategoryRepositoryInterface;

class TicketCategoryRepository implements TicketCategoryRepositoryInterface
{
    public function findById(int $id): ?TicketCategory
    {
        return TicketCategory::with('concert')->find($id);
    }

    public function create(array $data): TicketCategory
    {
        return TicketCategory::create($data)->refresh();
    }

    public function reserveStock(int $categoryId, int $quantity): bool
    {
        // UPDATE atomik: aman dari race condition (dua pembeli bersamaan)
        $affected = TicketCategory::whereKey($categoryId)
            ->whereRaw('quota - sold >= ?', [$quantity])
            ->increment('sold', $quantity);

        return $affected > 0;
    }

    public function releaseStock(int $categoryId, int $quantity): void
    {
        TicketCategory::whereKey($categoryId)->decrement('sold', $quantity);
    }
}