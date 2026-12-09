<?php

namespace Tests\Unit;

use App\Discounts\PercentageDiscount;
use App\Domain\OrderDraft;
use Tests\TestCase;

class OrderDraftTest extends TestCase
{
    public function test_subtotal_sums_all_lines(): void
    {
        $draft = new OrderDraft();
        $draft->addLine(1, 'VIP', 500000, 2);
        $draft->addLine(2, 'Regular', 200000, 1);

        $this->assertSame(1200000, $draft->subtotal());
        $this->assertCount(2, $draft->lines());
    }

    public function test_total_after_discount(): void
    {
        $draft = new OrderDraft();
        $draft->addLine(1, 'VIP', 500000, 2);
        $draft->applyDiscount(new PercentageDiscount(10));

        $this->assertSame(100000, $draft->discountAmount());
        $this->assertSame(900000, $draft->total());
    }
}