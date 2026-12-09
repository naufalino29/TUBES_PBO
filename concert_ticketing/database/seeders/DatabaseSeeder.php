<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Lewati jika data sudah ada
        if (DB::table('venues')->exists()) {
            $this->command?->info('Data sudah ada, seeder dilewati.');
            return;
        }

        $path = storage_path('database/seed.sql');

        if (! is_file($path)) {
            throw new RuntimeException("File seed tidak ditemukan: {$path}");
        }

        DB::transaction(fn () => DB::unprepared(file_get_contents($path)));

        $this->command?->info('Data awal dimuat dari storage/database/seed.sql');
    }
}