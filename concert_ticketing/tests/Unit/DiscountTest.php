<?php

namespace Tests\Unit;

use App\Contracts\DiscountInterface;
use App\Discounts\FixedDiscount;
use App\Discounts\NoDiscount;
use App\Discounts\PercentageDiscount;
use InvalidArgumentException;
use Tests\TestCase;

class DiscountTest extends TestCase
{
    public function test_percentage_discount_is_calculated(): void
    {
        $this->assertSame(100000, (new PercentageDiscount(10))->discountAmount(1000000));
    }

    public function test_fixed_discount_never_exceeds_subtotal(): void
    {
        $this->assertSame(30000, (new FixedDiscount(50000))->discountAmount(30000));
    }

    public function test_no_discount_returns_zero(): void
    {
        $this->assertSame(0, (new NoDiscount())->discountAmount(500000));
    }

    public function test_percentage_out_of_range_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PercentageDiscount(150);
    }

    public function test_all_discounts_implement_the_interface(): void
    {
        foreach ([new PercentageDiscount(5), new FixedDiscount(1000), new NoDiscount()] as $d) {
            $this->assertInstanceOf(DiscountInterface::class, $d);
        }
    }
}