<?php

namespace App\Contracts;

use App\Domain\Order;

interface OrderRepositoryInterface
{
    public function find(int $id): ?Order;

    /** Menyimpan order; jika id masih null, id baru dibuatkan. */
    public function save(Order $order): Order;
}
