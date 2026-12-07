<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ResourceNotFoundException;
use App\Repositories\Contracts\ConcertRepositoryInterface;
use App\Repositories\Contracts\TicketCategoryRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketCategoryController extends ApiController
{
    public function __construct(
        private readonly ConcertRepositoryInterface $concerts,
        private readonly TicketCategoryRepositoryInterface $categories,
    ) {}

    public function store(Request $request, int $concertId): JsonResponse
    {
        $concert = $this->concerts->findById($concertId)
            ?? throw new ResourceNotFoundException('Concert', $concertId);

        $data = $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        $category = $this->categories->create($data + ['concert_id' => $concert->id]);

        return $this->success($category, 'Kategori tiket berhasil dibuat.', 201);
    }
}