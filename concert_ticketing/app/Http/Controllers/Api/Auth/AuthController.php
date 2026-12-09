<?php

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\InvalidCredentialsException;
use App\Http\Controllers\Api\ApiController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

abstract class AuthController extends ApiController
{
    private const TOKEN_DAYS = 30;

    /** @return class-string<Model> */
    abstract protected function accountModel(): string;

    abstract protected function role(): string;

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $model = $this->accountModel();
        $account = $model::query()->where('email', $data['email'])->first();

        if ($account === null || ! Hash::check($data['password'], $account->password)) {
            throw new InvalidCredentialsException($data['email']);
        }

        return $this->success($this->tokenPayload($account), 'Login berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logout berhasil.');
    }

    protected function tokenPayload(Model $account): array
    {
        $expiresAt = now()->addDays(self::TOKEN_DAYS);
        $token = $account->createToken($this->role(), ['*'], $expiresAt)->plainTextToken;

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
            'role' => $this->role(),
            'account' => $account,
        ];
    }
}