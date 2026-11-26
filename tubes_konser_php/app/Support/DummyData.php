<?php

namespace App\Support;

/** Data dummy buatan sendiri (bukan dataset publik). */
class DummyData
{
    public static function concerts(): array
    {
        return [
            [
                'id' => 1, 'name' => 'Langit Senja Tour', 'artist' => 'Nona Aksara', 'date' => '2027-02-14 19:00',
                'venue' => ['name' => 'Gedung Sabuga', 'city' => 'Bandung', 'capacity' => 5000],
                'tickets' => [
                    ['category' => 'regular', 'base_price' => 350000, 'quota' => 100, 'sold' => 0],
                    ['category' => 'vip', 'base_price' => 350000, 'quota' => 20, 'sold' => 0],
                ],
            ],
            [
                'id' => 2, 'name' => 'Malam Gamelan Elektrik', 'artist' => 'Laras Digital', 'date' => '2027-03-20 20:00',
                'venue' => ['name' => 'Lapangan Banteng', 'city' => 'Jakarta', 'capacity' => 12000],
                'tickets' => [
                    ['category' => 'regular', 'base_price' => 275000, 'quota' => 200, 'sold' => 0],
                    ['category' => 'vip', 'base_price' => 275000, 'quota' => 30, 'sold' => 0],
                ],
            ],
            [
                'id' => 3, 'name' => 'Pesta Pantai Akustik', 'artist' => 'Trio Karang', 'date' => '2027-04-10 16:30',
                'venue' => ['name' => 'Pantai Kuta Stage', 'city' => 'Bali', 'capacity' => 3000],
                'tickets' => [
                    ['category' => 'regular', 'base_price' => 200000, 'quota' => 80, 'sold' => 0],
                    ['category' => 'vip', 'base_price' => 200000, 'quota' => 10, 'sold' => 0],
                ],
            ],
        ];
    }
}
