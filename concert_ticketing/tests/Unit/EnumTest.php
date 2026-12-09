<?php

namespace Tests\Unit;

use App\Enums\ConcertStatus;
use App\Enums\OrderStatus;
use Tests\TestCase;

class EnumTest extends TestCase
{
    public function test_pending_can_move_to_paid_and_cancelled(): void
    {
        $this->assertTrue(OrderStatus::PENDING->canTransitionTo(OrderStatus::PAID));
        $this->assertTrue(OrderStatus::PENDING->canTransitionTo(OrderStatus::CANCELLED));
    }

    public function test_paid_is_final_and_cannot_be_cancelled(): void
    {
        $this->assertTrue(OrderStatus::PAID->isFinal());
        $this->assertFalse(OrderStatus::PAID->canTransitionTo(OrderStatus::CANCELLED));
    }

    public function test_only_cancelled_and_expired_release_quota(): void
    {
        $this->assertTrue(OrderStatus::CANCELLED->releasesQuota());
        $this->assertTrue(OrderStatus::EXPIRED->releasesQuota());
        $this->assertFalse(OrderStatus::PAID->releasesQuota());
    }

    public function test_only_on_sale_concert_is_purchasable(): void
    {
        $this->assertTrue(ConcertStatus::ON_SALE->isPurchasable());
        $this->assertFalse(ConcertStatus::DRAFT->isPurchasable());
        $this->assertFalse(ConcertStatus::SOLD_OUT->isPurchasable());
    }
}