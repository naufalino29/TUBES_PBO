<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Domain\Order;

class JsonOrderRepository implements OrderRepositoryInterface
{
    public function __construct(private readonly string $path) {}

    public function find(int $id): ?Order
    {
        foreach ($this->read() as $d) {
            if ($d['id'] === $id) {
                return Order::fromArray($d);
            }
        }
        return null;
    }

    public function save(Order $order): Order
    {
        $rows = $this->read();
        if ($order->id() === null) {
            $order->assignId(count($rows) === 0 ? 1 : max(array_column($rows, 'id')) + 1);
        }
        $replaced = false;
        foreach ($rows as $i => $d) {
            if ($d['id'] === $order->id()) {
                $rows[$i] = $order->toArray();
                $replaced = true;
            }
        }
        if (!$replaced) {
            $rows[] = $order->toArray();
        }
        $this->write($rows);
        return $order;
    }

    private function read(): array
    {
        if (!is_file($this->path)) {
            return [];
        }
        return json_decode((string) file_get_contents($this->path), true) ?? [];
    }

    private function write(array $rows): void
    {
        @mkdir(dirname($this->path), 0777, true);
        file_put_contents($this->path, json_encode($rows, JSON_PRETTY_PRINT), LOCK_EX);
    }
}
