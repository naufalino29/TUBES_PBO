<?php

namespace App\Http\Controllers\Api;

use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends ApiController
{
    public function __construct(private readonly OrderService $orders) {}

    public function index(): JsonResponse
    {
        return $this->success($this->orders->listOrders());
    }

    public function show(int $id): JsonResponse
    {
        return $this->success($this->orders->getOrder($id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email',
            'promo_code' => 'nullable|string|max:30',
            'items' => 'required|array|min:1',
            'items.*.ticket_category_id' => 'required|integer|distinct',
            'items.*.quantity' => 'required|integer|min:1|max:10',
        ]);

        return $this->success($this->orders->createOrder($data), 'Order berhasil dibuat.', 201);
    }

    public function pay(int $id): JsonResponse
    {
        return $this->success($this->orders->payOrder($id), 'Pembayaran berhasil (simulasi).');
    }

    public function cancel(int $id): JsonResponse
    {
        return $this->success($this->orders->cancelOrder($id), 'Order dibatalkan.');
    }
}