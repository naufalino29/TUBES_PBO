<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'app' => 'Concert Ticketing API',
    'docs' => 'Lihat README.md',
]));