<?php

namespace App\Http;

use App\Enums\TicketCategory;
use App\Exceptions\ValidationException;
use App\Services\TicketingService;

class OrderController
{
    public function __construct(private readonly TicketingService $service) {}

    public function store(array $body): array
    {
        $concertId = $body['concert_id'] ?? null;
        $name = trim((string) ($body['customer_name'] ?? ''));
        $email = (string) ($body['customer_email'] ?? '');
        $items = $body['items'] ?? null;

        if (!is_int($concertId)) {
            throw new ValidationException('concert_id', 'wajib berupa angka');
        }
        if ($name === '' || mb_strlen($name) > 100) {
            throw new ValidationException('customer_name', 'wajib diisi (maks 100 karakter)');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('customer_email', 'format email salah');
        }
        if (!is_array($items) || $items === []) {
            throw new ValidationException('items', 'minimal 1 item');
        }
        foreach ($items as $item) {
            if (!is_array($item) || TicketCategory::tryFrom((string) ($item['category'] ?? '')) === null) {
                throw new ValidationException('items.category', 'gunakan regular atau vip');
            }
            $qty = $item['quantity'] ?? null;
            if (!is_int($qty) || $qty < 1 || $qty > 10) {
                throw new ValidationException('items.quantity', 'harus 1-10');
            }
        }

        $order = $this->service->placeOrder($concertId, $name, $email, $items);
        return [201, ['success' => true, 'data' => $order->toArray()]];
    }

    public function show(int $id): array
    {
        return [200, ['success' => true, 'data' => $this->service->getOrder($id)->toArray()]];
    }

    public function pay(int $id): array
    {
        return [200, ['success' => true, 'data' => $this->service->payOrder($id)->toArray()]];
    }

    public function cancel(int $id): array
    {
        return [200, ['success' => true, 'data' => $this->service->cancelOrder($id)->toArray()]];
    }
}
