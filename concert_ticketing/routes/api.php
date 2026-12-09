<?php

use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\ConcertController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TicketCategoryController;
use App\Http\Controllers\Api\UserOrderController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (kompatibilitas, tanpa token) ----------
Route::apiResource('concerts', ConcertController::class)->parameters(['concerts' => 'id']);
Route::post('concerts/{concertId}/ticket-categories', [TicketCategoryController::class, 'store']);

Route::get('orders', [OrderController::class, 'index']);
Route::post('orders', [OrderController::class, 'store']);
Route::get('orders/{id}', [OrderController::class, 'show']);
Route::post('orders/{id}/pay', [OrderController::class, 'pay']);
Route::post('orders/{id}/cancel', [OrderController::class, 'cancel']);

// ---------- User ----------
Route::prefix('user')->group(function () {
    Route::post('register', [UserAuthController::class, 'register']);
    Route::post('login', [UserAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'role:user'])->group(function () {
        Route::get('me', [UserAuthController::class, 'me']);
        Route::post('logout', [UserAuthController::class, 'logout']);

        Route::get('orders', [UserOrderController::class, 'index']);
        Route::post('orders', [UserOrderController::class, 'store']);
        Route::get('orders/{id}', [UserOrderController::class, 'show']);
        Route::post('orders/{id}/pay', [UserOrderController::class, 'pay']);
        Route::post('orders/{id}/cancel', [UserOrderController::class, 'cancel']);
    });
});

// ---------- Admin ----------
Route::prefix('admin')->group(function () {
    Route::post('register', [AdminAuthController::class, 'register']);
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('me', [AdminAuthController::class, 'me']);
        Route::post('logout', [AdminAuthController::class, 'logout']);

        Route::apiResource('concerts', ConcertController::class)
            ->parameters(['concerts' => 'id'])
            ->names('admin.concerts');
        Route::post('concerts/{concertId}/ticket-categories', [TicketCategoryController::class, 'store']);

        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{id}', [OrderController::class, 'show']);
        Route::post('orders/{id}/pay', [OrderController::class, 'pay']);
        Route::post('orders/{id}/cancel', [OrderController::class, 'cancel']);
    });
});