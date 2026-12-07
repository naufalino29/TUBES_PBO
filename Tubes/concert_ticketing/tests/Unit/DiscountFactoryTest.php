<?php

namespace Tests\Unit;

use App\Discounts\DiscountFactory;
use App\Discounts\FixedDiscount;
use App\Discounts\PercentageDiscount;
use App\Exceptions\InvalidPromoCodeException;
use App\Models\PromoCode;
use Tests\TestCase;

class DiscountFactoryTest extends TestCase
{
    public function test_factory_builds_discount_by_promo_type(): void
    {
        $factory = new DiscountFactory();

        $p = new PromoCode(['code' => 'A', 'type' => 'percentage', 'value' => 10, 'is_active' => true]);
        $f = new PromoCode(['code' => 'B', 'type' => 'fixed', 'value' => 5000, 'is_active' => true]);

        $this->assertInstanceOf(PercentageDiscount::class, $factory->fromPromo($p));
        $this->assertInstanceOf(FixedDiscount::class, $factory->fromPromo($f));
    }

    public function test_expired_promo_throws_exception_with_data(): void
    {
        $promo = new PromoCode([
            'code' => 'OLD', 'type' => 'fixed', 'value' => 1000,
            'is_active' => true, 'expires_at' => now()->subDay(),
        ]);

        try {
            (new DiscountFactory())->fromPromo($promo);
            $this->fail('Exception seharusnya dilempar.');
        } catch (InvalidPromoCodeException $e) {
            $this->assertSame('OLD', $e->promoCode);
            $this->assertSame('INVALID_PROMO_CODE', $e->errorCode());
        }
    }
}