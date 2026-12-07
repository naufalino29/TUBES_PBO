<?php

namespace App\Discounts;

use App\Contracts\DiscountInterface;
use App\Exceptions\InvalidPromoCodeException;
use App\Models\PromoCode;

final class DiscountFactory
{
    public function fromPromo(PromoCode $promo): DiscountInterface
    {
        if (! $promo->isUsable()) {
            throw new InvalidPromoCodeException($promo->code, 'Kode promo tidak aktif atau sudah kedaluwarsa.');
        }

        return match ($promo->type) {
            'percentage' => new PercentageDiscount($promo->value),
            'fixed' => new FixedDiscount($promo->value),
            default => throw new InvalidPromoCodeException($promo->code, "Tipe promo '{$promo->type}' tidak dikenali."),
        };
    }
}