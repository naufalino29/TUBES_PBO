<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

final class UserAuthController extends AuthController
{
    protected function accountModel(): string
    {
        return User::class;
    }

    protected function role(): string
    {
        return 'user';
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create(Arr::only($data, ['name', 'email', 'password']));

        return $this->success($user, 'Registrasi berhasil. Silakan login.', 201);
    }
}