<?php

namespace Tests\Unit;

use App\Contracts\Priceable;
use App\Domain\Order;
use App\Domain\RegularTicket;
use App\Domain\Customer;
use App\Domain\VipTicket;
use App\Enums\OrderStatus;
use App\Enums\TicketCategory;
use App\Exceptions\ConcertNotFoundException;
use App\Exceptions\InvalidOrderStateException;
use App\Exceptions\TicketSoldOutException;
use App\Repositories\JsonConcertRepository;
use App\Repositories\JsonOrderRepository;
use App\Services\TicketingService;
use PHPUnit\Framework\TestCase;

class TicketingTest extends TestCase
{
    private string $dir;
    private TicketingService $service;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/konser_' . uniqid();
        $this->service = new TicketingService(
            new JsonConcertRepository($this->dir . '/c.json'),
            new JsonOrderRepository($this->dir . '/o.json'),
        );
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->dir . '/*.json') ?: []);
        @rmdir($this->dir);
    }

    public function test_enum_category_has_behavior(): void
    {
        $this->assertSame('Tiket VIP', TicketCategory::VIP->label());
        $this->assertSame(2.5, TicketCategory::VIP->priceMultiplier());
        $this->assertInstanceOf(RegularTicket::class, TicketCategory::REGULAR->createTicket(100000, 5));
    }

    public function test_order_status_transition_rules(): void
    {
        $this->assertTrue(OrderStatus::PENDING->canTransitionTo(OrderStatus::PAID));
        $this->assertFalse(OrderStatus::PAID->canTransitionTo(OrderStatus::CANCELLED));
        $this->assertTrue(OrderStatus::CANCELLED->isFinal());
    }

    public function test_regular_and_vip_price_differ_via_inheritance(): void
    {
        $this->assertEquals(350000.0, (new RegularTicket(350000, 10))->calculatePrice());
        $this->assertEquals(350000 * 2.5 + 150000, (new VipTicket(350000, 10))->calculatePrice());
    }

    public function test_interface_implemented_by_multiple_classes(): void
    {
        $this->assertInstanceOf(Priceable::class, new RegularTicket(1, 1));
        $this->assertInstanceOf(Priceable::class, new VipTicket(1, 1));
        $this->assertInstanceOf(Priceable::class, new Order(null, new Customer('A', 'a@b.c'), 1));
    }

    public function test_sold_out_exception_carries_data(): void
    {
        $ticket = new VipTicket(100000, 2);
        try {
            $ticket->reserve(5);
            $this->fail('Seharusnya melempar TicketSoldOutException');
        } catch (TicketSoldOutException $e) {
            $this->assertSame(5, $e->requested);
            $this->assertSame(2, $e->available);
            $this->assertSame(TicketCategory::VIP, $e->category);
            $this->assertSame(409, $e->statusCode());
        }
    }

    public function test_place_order_computes_total_and_reduces_stock(): void
    {
        $order = $this->service->placeOrder(1, 'Budi', 'budi@mail.com', [
            ['category' => 'regular', 'quantity' => 2],
            ['category' => 'vip', 'quantity' => 1],
        ]);
        $this->assertSame(1, $order->id());
        $this->assertEquals(2 * 350000 + (350000 * 2.5 + 150000), $order->calculatePrice());
        $this->assertSame(98, $this->service->getConcert(1)->ticketFor(TicketCategory::REGULAR)->available());
    }

    public function test_place_order_beyond_stock_fails_and_keeps_stock(): void
    {
        try {
            $this->service->placeOrder(3, 'Sari', 'sari@mail.com', [['category' => 'vip', 'quantity' => 11]]);
            $this->fail('Seharusnya sold out');
        } catch (TicketSoldOutException) {
            $this->assertSame(10, $this->service->getConcert(3)->ticketFor(TicketCategory::VIP)->available());
        }
    }

    public function test_pay_then_cancel_is_rejected(): void
    {
        $order = $this->service->placeOrder(1, 'Budi', 'budi@mail.com', [['category' => 'regular', 'quantity' => 1]]);
        $this->service->payOrder($order->id());
        $this->expectException(InvalidOrderStateException::class);
        $this->service->cancelOrder($order->id());
    }

    public function test_cancel_releases_stock(): void
    {
        $order = $this->service->placeOrder(2, 'Dewi', 'dewi@mail.com', [['category' => 'vip', 'quantity' => 3]]);
        $this->assertSame(27, $this->service->getConcert(2)->ticketFor(TicketCategory::VIP)->available());
        $this->service->cancelOrder($order->id());
        $this->assertSame(30, $this->service->getConcert(2)->ticketFor(TicketCategory::VIP)->available());
    }

    public function test_unknown_concert_throws_not_found(): void
    {
        $this->expectException(ConcertNotFoundException::class);
        $this->service->getConcert(999);
    }
}
