<?php

namespace Database\Seeders;

use App\Enums\ConcertStatus;
use App\Models\Concert;
use App\Models\PromoCode;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $jakarta = Venue::create([
            'name' => 'Gelora Nusantara Arena', 'city' => 'Jakarta',
            'address' => 'Jl. Contoh Raya No. 1', 'capacity' => 20000,
        ]);
        $bandung = Venue::create([
            'name' => 'Lembah Pelangi Hall', 'city' => 'Bandung',
            'address' => 'Jl. Fiktif No. 22', 'capacity' => 5000,
        ]);

        $c1 = Concert::create([
            'venue_id' => $jakarta->id, 'title' => 'Malam Senja Festival',
            'artist' => 'Senja Biru Band', 'description' => 'Konser akbar akhir tahun.',
            'concert_date' => now()->addMonths(2), 'status' => ConcertStatus::ON_SALE,
        ]);
        $c1->ticketCategories()->createMany([
            ['name' => 'VIP', 'price' => 1500000, 'quota' => 100],
            ['name' => 'Festival', 'price' => 750000, 'quota' => 500],
            ['name' => 'Regular', 'price' => 350000, 'quota' => 1000],
        ]);

        $c2 = Concert::create([
            'venue_id' => $bandung->id, 'title' => 'Akustik Laut Tenang',
            'artist' => 'Nadira Laut', 'description' => 'Konser akustik intim.',
            'concert_date' => now()->addMonths(3), 'status' => ConcertStatus::ON_SALE,
        ]);
        $c2->ticketCategories()->createMany([
            ['name' => 'Premium', 'price' => 600000, 'quota' => 50],
            ['name' => 'Regular', 'price' => 250000, 'quota' => 300],
        ]);

        Concert::create([
            'venue_id' => $jakarta->id, 'title' => 'Bumi Berdentum Live',
            'artist' => 'Rimba Elektrik', 'description' => 'Belum dibuka.',
            'concert_date' => now()->addMonths(5), 'status' => ConcertStatus::DRAFT,
        ]);

        PromoCode::create(['code' => 'HEMAT10', 'type' => 'percentage', 'value' => 10]);
        PromoCode::create(['code' => 'POTONG50K', 'type' => 'fixed', 'value' => 50000]);
        PromoCode::create([
            'code' => 'KADALUARSA', 'type' => 'percentage', 'value' => 20,
            'expires_at' => now()->subDay(),
        ]);
    }
}