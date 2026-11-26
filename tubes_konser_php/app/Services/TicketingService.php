<?php

namespace App\Services;

use App\Contracts\ConcertRepositoryInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Domain\Concert;
use App\Domain\Customer;
use App\Domain\Order;
use App\Enums\OrderStatus;
use App\Enums\TicketCategory;
use App\Exceptions\ConcertNotFoundException;
use App\Exceptions\OrderNotFoundException;

class TicketingService
{
    // Dependency injection via constructor (interface, bukan implementasi konkret).
    public function __construct(
        private readonly ConcertRepositoryInterface $concerts,
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /** @return Concert[] */
    public function listConcerts(): array
    {
        return $this->concerts->all();
    }

    public function getConcert(int $id): Concert
    {
        return $this->concerts->find($id) ?? throw new ConcertNotFoundException($id);
    }

    /** @param array<int, array{category: string, quantity: int}> $items */
    public function placeOrder(int $concertId, string $name, string $email, array $items): Order
    {
        $concert = $this->getConcert($concertId);
        $order = new Order(null, new Customer($name, $email), $concertId);

        foreach ($items as $item) {
            $category = TicketCategory::from($item['category']);
            $ticket = $concert->ticketFor($category);
            $ticket->reserve($item['quantity']); // lempar TicketSoldOutException bila stok kurang
            $order->addItem($category, $item['quantity'], $ticket->calculatePrice());
        }

        $this->concerts->save($concert);
        return $this->orders->save($order);
    }

    public function getOrder(int $id): Order
    {
        return $this->orders->find($id) ?? throw new OrderNotFoundException($id);
    }

    public function payOrder(int $id): Order
    {
        $order = $this->getOrder($id);
        $order->transitionTo(OrderStatus::PAID);
        return $this->orders->save($order);
    }

    public function cancelOrder(int $id): Order
    {
        $order = $this->getOrder($id);
        $order->transitionTo(OrderStatus::CANCELLED);

        $concert = $this->getConcert($order->concertId);
        foreach ($order->items() as $item) {
            $concert->ticketFor($item->category)?->release($item->quantity);
        }
        $this->concerts->save($concert);
        return $this->orders->save($order);
    }
}
