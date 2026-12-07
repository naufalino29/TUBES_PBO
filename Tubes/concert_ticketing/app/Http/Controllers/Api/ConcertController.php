<?php

namespace App\Http\Controllers\Api;

use App\Enums\ConcertStatus;
use App\Exceptions\ResourceNotFoundException;
use App\Repositories\Contracts\ConcertRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConcertController extends ApiController
{
    public function __construct(private readonly ConcertRepositoryInterface $concerts) {}

    public function index(Request $request): JsonResponse
    {
        return $this->success($this->concerts->all($request->only(['status', 'city'])));
    }

    public function show(int $id): JsonResponse
    {
        return $this->success($this->findOrFail($id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'venue_id' => 'required|integer|exists:venues,id',
            'title' => 'required|string|max:150',
            'artist' => 'required|string|max:100',
            'description' => 'nullable|string',
            'concert_date' => 'required|date|after:now',
            'status' => ['nullable', Rule::enum(ConcertStatus::class)],
        ]);

        return $this->success($this->concerts->create($data), 'Konser berhasil dibuat.', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $concert = $this->findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string|max:150',
            'artist' => 'sometimes|string|max:100',
            'description' => 'nullable|string',
            'concert_date' => 'sometimes|date',
            'status' => ['sometimes', Rule::enum(ConcertStatus::class)],
        ]);

        return $this->success($this->concerts->update($concert, $data), 'Konser berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->concerts->delete($this->findOrFail($id));

        return $this->success(null, 'Konser berhasil dihapus.');
    }

    private function findOrFail(int $id)
    {
        return $this->concerts->findById($id)
            ?? throw new ResourceNotFoundException('Concert', $id);
    }
}