<?php

namespace App\Repositories\Contracts;

use App\Models\TicketCategory;

interface TicketCategoryRepositoryInterface
{
    public function findById(int $id): ?TicketCategory;
    public function create(array $data): TicketCategory;

    /** Tambah 'sold' secara atomik; false jika kuota tidak cukup. */
    public function reserveStock(int $categoryId, int $quantity): bool;

    public function releaseStock(int $categoryId, int $quantity): void;
}