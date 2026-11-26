<?php

namespace App\Domain;

use App\Contracts\Priceable;
use App\Enums\OrderStatus;
use App\Enums\TicketCategory;
use App\Exceptions\InvalidOrderStateException;

/** Order menyusun (composition) OrderItem: item hanya dibuat lewat Order::addItem(). */
class Order implements Priceable
{
    /** @var OrderItem[] */
    private array $items = [];
    private OrderStatus $status = OrderStatus::PENDING;

    public function __construct(
        private ?int $id,
        public readonly Customer $customer,
        public readonly int $concertId,
    ) {}

    public function id(): ?int
    {
        return $this->id;
    }

    public function assignId(int $id): void
    {
        $this->id ??= $id;
    }

    public function status(): OrderStatus
    {
        return $this->status;
    }

    public function addItem(TicketCategory $category, int $quantity, float $unitPrice): void
    {
        $this->items[] = new OrderItem($category, $quantity, $unitPrice);
    }

    /** @return OrderItem[] */
    public function items(): array
    {
        return $this->items;
    }

    public function calculatePrice(): float
    {
        return array_sum(array_map(fn (OrderItem $i) => $i->calculatePrice(), $this->items));
    }

    public function transitionTo(OrderStatus $target): void
    {
        if (!$this->status->canTransitionTo($target)) {
            throw new InvalidOrderStateException((int) $this->id, $this->status, $target);
        }
        $this->status = $target;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'concert_id' => $this->concertId,
            'customer' => $this->customer->toArray(),
            'status' => $this->status->value,
            'items' => array_map(fn (OrderItem $i) => $i->toArray(), $this->items),
            'total' => $this->calculatePrice(),
        ];
    }

    public static function fromArray(array $d): self
    {
        $o = new self($d['id'], Customer::fromArray($d['customer']), $d['concert_id']);
        foreach ($d['items'] as $i) {
            $o->addItem(TicketCategory::from($i['category']), $i['quantity'], (float) $i['unit_price']);
        }
        $o->status = OrderStatus::from($d['status']);
        return $o;
    }
}
