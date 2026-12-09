<?php

namespace App\Enums;

enum ConcertStatus: string
{
    case DRAFT = 'draft';
    case ON_SALE = 'on_sale';
    case SOLD_OUT = 'sold_out';
    case FINISHED = 'finished';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::ON_SALE => 'Penjualan Dibuka',
            self::SOLD_OUT => 'Tiket Habis',
            self::FINISHED => 'Selesai',
        };
    }

    public function isPurchasable(): bool
    {
        return $this === self::ON_SALE;
    }
}