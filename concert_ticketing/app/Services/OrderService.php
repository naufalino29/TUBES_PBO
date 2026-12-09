<?php

namespace App\Services;

use App\Contracts\DiscountInterface;
use App\Discounts\DiscountFactory;
use App\Discounts\NoDiscount;
use App\Domain\OrderDraft;
use App\Enums\OrderStatus;
use App\Exceptions\ConcertNotAvailableException;
use App\Exceptions\InsufficientQuotaException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\InvalidPromoCodeException;
use App\Exceptions\ResourceNotFoundException;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;
use App\Repositories\Contracts\TicketCategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly TicketCategoryRepositoryInterface $categories,
        private readonly PromoCodeRepositoryInterface $promos,
        private readonly DiscountFactory $discounts,
    ) {}

    public function listOrders(): Collection
    {
        return $this->orders->all();
    }

    public function getOrder(int $id): Order
    {
        return $this->orders->findById($id)
            ?? throw new ResourceNotFoundException('Order', $id);
    }

    public function createOrder(array $data): Order
    {
        $draft = new OrderDraft();

        foreach ($data['items'] as $item) {
            $category = $this->categories->findById($item['ticket_category_id'])
                ?? throw new ResourceNotFoundException('TicketCategory', $item['ticket_category_id']);

            $concert = $category->concert;
            if (! $concert->status->isPurchasable()) {
                throw new ConcertNotAvailableException($concert->id, $concert->status);
            }

            if ($category->availableStock() < $item['quantity']) {
                throw new InsufficientQuotaException($category->id, $item['quantity'], $category->availableStock());
            }

            $draft->addLine($category->id, $category->name, $category->price, $item['quantity']);
        }

        $promoCode = $data['promo_code'] ?? null;
        $draft->applyDiscount($this->resolveDiscount($promoCode));

        return DB::transaction(function () use ($draft, $data, $promoCode) {
            foreach ($draft->lines() as $line) {
                if (! $this->categories->reserveStock($line->ticketCategoryId, $line->quantity)) {
                    $fresh = $this->categories->findById($line->ticketCategoryId);
                    throw new InsufficientQuotaException(
                        $line->ticketCategoryId,
                        $line->quantity,
                        $fresh?->availableStock() ?? 0,
                    );
                }
            }

            return $this->orders->createFromDraft($draft, $data, $promoCode);
        });
    }

    public function payOrder(int $id): Order
    {
        return $this->transition($id, OrderStatus::PAID);
    }

    public function cancelOrder(int $id): Order
    {
        return $this->transition($id, OrderStatus::CANCELLED);
    }
        public function listOrdersForUser(int $userId): Collection
    {
        return $this->orders->allByUser($userId);
    }

    public function getOrderForUser(int $id, int $userId): Order
    {
        $order = $this->getOrder($id);

        if ((int) $order->user_id !== $userId) {
            throw new ResourceNotFoundException('Order', $id);
        }

        return $order;
    }

    public function payOrderForUser(int $id, int $userId): Order
    {
        $this->getOrderForUser($id, $userId);

        return $this->payOrder($id);
    }

    public function cancelOrderForUser(int $id, int $userId): Order
    {
        $this->getOrderForUser($id, $userId);

        return $this->cancelOrder($id);
    }

    private function transition(int $id, OrderStatus $target): Order
    {
        $order = $this->getOrder($id);

        if (! $order->status->canTransitionTo($target)) {
            throw new InvalidOrderTransitionException($order->status, $target);
        }

        return DB::transaction(function () use ($order, $target) {
            if ($target->releasesQuota()) {
                foreach ($order->items as $item) {
                    $this->categories->releaseStock($item->ticket_category_id, $item->quantity);
                }
            }

            return $this->orders->updateStatus($order, $target);
        });
    }

    private function resolveDiscount(?string $code): DiscountInterface
    {
        if ($code === null || $code === '') {
            return new NoDiscount();
        }

        $promo = $this->promos->findByCode($code)
            ?? throw new InvalidPromoCodeException($code, 'Kode promo tidak ditemukan.');

        return $this->discounts->fromPromo($promo);
    }
}