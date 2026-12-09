<?php

namespace App\Repositories\Contracts;

use App\Domain\OrderDraft;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function all(): Collection;
    public function allByUser(int $userId): Collection;
    public function findById(int $id): ?Order;
    public function createFromDraft(OrderDraft $draft, array $customer, ?string $promoCode): Order;
    public function updateStatus(Order $order, OrderStatus $status): Order;
}