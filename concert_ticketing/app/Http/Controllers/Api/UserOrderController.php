<?php

namespace App\Http\Controllers\Api;

use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserOrderController extends ApiController
{
    public function __construct(private readonly OrderService $orders) {}

    public function index(Request $request): JsonResponse
    {
        return $this->success($this->orders->listOrdersForUser($request->user()->id));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return $this->success($this->orders->getOrderForUser($id, $request->user()->id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'promo_code' => 'nullable|string|max:30',
            'items' => 'required|array|min:1',
            'items.*.ticket_category_id' => 'required|integer|distinct',
            'items.*.quantity' => 'required|integer|min:1|max:10',
        ]);

        $user = $request->user();

        $order = $this->orders->createOrder($data + [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'user_id' => $user->id,
        ]);

        return $this->success($order, 'Order berhasil dibuat.', 201);
    }

    public function pay(Request $request, int $id): JsonResponse
    {
        return $this->success(
            $this->orders->payOrderForUser($id, $request->user()->id),
            'Pembayaran berhasil (simulasi).',
        );
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        return $this->success(
            $this->orders->cancelOrderForUser($id, $request->user()->id),
            'Order dibatalkan.',
        );
    }
}