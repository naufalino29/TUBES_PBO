<?php

declare(strict_types=1);

// Demo CLI: php main.php
require __DIR__ . '/bootstrap.php';

use App\Exceptions\ApiException;
use App\Repositories\JsonConcertRepository;
use App\Repositories\JsonOrderRepository;
use App\Services\TicketingService;

$dir = __DIR__ . '/storage/demo';
array_map('unlink', glob($dir . '/*.json') ?: []); // mulai dari data dummy segar

$service = new TicketingService(
    new JsonConcertRepository($dir . '/concerts.json'),
    new JsonOrderRepository($dir . '/orders.json'),
);

function show(string $title, mixed $data): void
{
    echo "\n=== {$title} ===\n" . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}

try {
    show('Daftar konser', array_map(fn ($c) => $c->toArray(), $service->listConcerts()));

    $order = $service->placeOrder(1, 'Budi', 'budi@mail.com', [
        ['category' => 'regular', 'quantity' => 2],
        ['category' => 'vip', 'quantity' => 1],
    ]);
    show('Pesanan dibuat', $order->toArray());
    show('Pesanan dibayar', $service->payOrder($order->id())->toArray());

    $order2 = $service->placeOrder(2, 'Dewi', 'dewi@mail.com', [['category' => 'vip', 'quantity' => 3]]);
    show('Pesanan dibatalkan (stok kembali)', $service->cancelOrder($order2->id())->toArray());

    echo "\n=== Uji error: stok VIP habis ===\n";
    $service->placeOrder(3, 'Sari', 'sari@mail.com', [['category' => 'vip', 'quantity' => 99]]);
} catch (ApiException $e) {
    show('Exception ' . $e::class, $e->toArray());
}
