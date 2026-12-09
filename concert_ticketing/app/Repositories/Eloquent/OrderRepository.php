<?php

namespace App\Repositories\Eloquent;

use App\Domain\OrderDraft;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderRepository implements OrderRepositoryInterface
{
    public function all(): Collection
    {
        return Order::with('items')->latest()->get();
    }

    public function allByUser(int $userId): Collection
    {
        return Order::with('items')->where('user_id', $userId)->latest()->get();
    }

    public function findById(int $id): ?Order
    {
        return Order::with('items')->find($id);
    }

    public function createFromDraft(OrderDraft $draft, array $customer, ?string $promoCode): Order
    {
        return DB::transaction(function () use ($draft, $customer, $promoCode) {
            $order = Order::create([
                'user_id' => $customer['user_id'] ?? null,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'customer_name' => $customer['customer_name'],
                'customer_email' => $customer['customer_email'],
                'status' => OrderStatus::PENDING,
                'promo_code' => $promoCode ? strtoupper($promoCode) : null,
                'subtotal' => $draft->subtotal(),
                'discount_amount' => $draft->discountAmount(),
                'total_amount' => $draft->total(),
            ]);

            foreach ($draft->lines() as $line) {
                $order->items()->create([
                    'ticket_category_id' => $line->ticketCategoryId,
                    'quantity' => $line->quantity,
                    'unit_price' => $line->unitPrice,
                    'subtotal' => $line->subtotal(),
                ]);
            }

            return $order->load('items');
        });
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        $order->status = $status;

        if ($status === OrderStatus::PAID) {
            $order->paid_at = now();
        }

        $order->save();

        return $order->load('items');
    }
}