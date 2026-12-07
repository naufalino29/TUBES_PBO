<?php

use App\Http\Controllers\Api\ConcertController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TicketCategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('concerts', ConcertController::class)->parameters(['concerts' => 'id']);
Route::post('concerts/{concertId}/ticket-categories', [TicketCategoryController::class, 'store']);

Route::get('orders', [OrderController::class, 'index']);
Route::post('orders', [OrderController::class, 'store']);
Route::get('orders/{id}', [OrderController::class, 'show']);
Route::post('orders/{id}/pay', [OrderController::class, 'pay']);
Route::post('orders/{id}/cancel', [OrderController::class, 'cancel']);