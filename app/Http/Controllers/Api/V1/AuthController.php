<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\LoginUserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends ApiController
{
    public function login(LoginUserRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credentials)) {
            $attemptedUser = User::where('email', $request->string('email')->toString())->first();
            AuditLog::create([
                'user_id' => $attemptedUser?->id,
                'action' => 'login_failed',
                'description' => "Failed login attempt for {$request->string('email')->toString()}.",
                'ip_address' => $request->ip(),
                'logged_at' => now(),
            ]);

            return $this->error('Invalid credentials.', 401);
        }

        /** @var User $user */
        $user = auth('api')->user();

        if (! $user->is_active) {
            auth('api')->logout();

            return $this->error('Account is inactive.', 403);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => "User {$user->name} logged in.",
            'ip_address' => $request->ip(),
            'logged_at' => now(),
        ]);

        return $this->ok('Authenticated', [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function me(): JsonResponse
    {
        return $this->ok('Authenticated user retrieved.', auth('api')->user());
    }

    public function refresh(): JsonResponse
    {
        return $this->ok('Token refreshed.', [
            'access_token' => auth('api')->refresh(),
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = auth('api')->user();

        if ($user) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'description' => "User {$user->name} logged out.",
                'ip_address' => $request->ip(),
                'logged_at' => now(),
            ]);
        }

        auth('api')->logout();

        return $this->ok('Successfully logged out.');
    }
}
