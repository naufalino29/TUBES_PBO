<?php

namespace Tests\Unit;

use App\Discounts\DiscountFactory;
use App\Enums\ConcertStatus;
use App\Enums\OrderStatus;
use App\Exceptions\ConcertNotAvailableException;
use App\Exceptions\InsufficientQuotaException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Concert;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketCategory;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;
use App\Repositories\Contracts\TicketCategoryRepositoryInterface;
use App\Services\OrderService;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    private OrderRepositoryInterface&MockObject $orders;
    private TicketCategoryRepositoryInterface&MockObject $categories;
    private PromoCodeRepositoryInterface&MockObject $promos;
    private OrderService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orders = $this->createMock(OrderRepositoryInterface::class);
        $this->categories = $this->createMock(TicketCategoryRepositoryInterface::class);
        $this->promos = $this->createMock(PromoCodeRepositoryInterface::class);

        $this->service = new OrderService($this->orders, $this->categories, $this->promos, new DiscountFactory());
    }

    private function makeCategory(int $quota = 100, int $sold = 0, ConcertStatus $status = ConcertStatus::ON_SALE): TicketCategory
    {
        $concert = new Concert();
        $concert->id = 1;
        $concert->status = $status;

        $category = new TicketCategory(['name' => 'VIP', 'price' => 500000, 'quota' => $quota, 'sold' => $sold]);
        $category->id = 1;
        $category->setRelation('concert', $concert);

        return $category;
    }

    private function payload(int $qty): array
    {
        return [
            'customer_name' => 'Budi',
            'customer_email' => 'budi@example.com',
            'items' => [['ticket_category_id' => 1, 'quantity' => $qty]],
        ];
    }

    public function test_create_order_success(): void
    {
        $expected = new Order(['order_number' => 'ORD-TEST']);

        $this->categories->method('findById')->willReturn($this->makeCategory());
        $this->categories->method('reserveStock')->willReturn(true);
        $this->orders->expects($this->once())->method('createFromDraft')->willReturn($expected);

        $this->assertSame($expected, $this->service->createOrder($this->payload(2)));
    }

    public function test_insufficient_quota_exception_carries_data(): void
    {
        $this->categories->method('findById')->willReturn($this->makeCategory(quota: 10, sold: 9));

        try {
            $this->service->createOrder($this->payload(5));
            $this->fail('InsufficientQuotaException seharusnya dilempar.');
        } catch (InsufficientQuotaException $e) {
            $this->assertSame(5, $e->requested);
            $this->assertSame(1, $e->available);
            $this->assertSame(409, $e->httpStatus());
        }
    }

    public function test_concert_not_on_sale_is_rejected(): void
    {
        $this->categories->method('findById')->willReturn($this->makeCategory(status: ConcertStatus::DRAFT));

        $this->expectException(ConcertNotAvailableException::class);
        $this->service->createOrder($this->payload(1));
    }

    public function test_paying_an_already_paid_order_throws(): void
    {
        $order = new Order();
        $order->id = 1;
        $order->status = OrderStatus::PAID;
        $this->orders->method('findById')->willReturn($order);

        $this->expectException(InvalidOrderTransitionException::class);
        $this->service->payOrder(1);
    }

    public function test_cancel_order_releases_stock(): void
    {
        $order = new Order();
        $order->id = 1;
        $order->status = OrderStatus::PENDING;
        $order->setRelation('items', collect([new OrderItem(['ticket_category_id' => 1, 'quantity' => 3])]));

        $this->orders->method('findById')->willReturn($order);
        $this->orders->method('updateStatus')->willReturnArgument(0);
        $this->categories->expects($this->once())->method('releaseStock')->with(1, 3);

        $this->service->cancelOrder(1);
    }
}