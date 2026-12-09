<?php

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\AdminRegistrationClosedException;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

final class AdminAuthController extends AuthController
{
    protected function accountModel(): string
    {
        return Admin::class;
    }

    protected function role(): string
    {
        return 'admin';
    }

    /** Admin pertama saja, dan hanya di APP_ENV=local. */
    public function register(Request $request): JsonResponse
    {
        if (! app()->environment('local')) {
            throw new AdminRegistrationClosedException('hanya tersedia di environment local.');
        }

        if (Admin::query()->exists()) {
            throw new AdminRegistrationClosedException('admin pertama sudah dibuat.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = Admin::create(Arr::only($data, ['name', 'email', 'password']));

        return $this->success($admin, 'Admin pertama berhasil dibuat. Silakan login.', 201);
    }
}