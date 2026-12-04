<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 422);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Akun dinonaktifkan.'], 403);
        }

        $tokenResult = $user->createToken($validated['device_name'] ?? 'api-client');

        ActivityLog::record('auth.api_login', $user, ['device' => $validated['device_name'] ?? 'api-client'], $user->id);

        return response()->json([
            'token' => $tokenResult['plainTextToken'],
            'token_type' => 'Bearer',
            'expires_at' => $tokenResult['accessToken']->expires_at?->toIso8601String(),
            'abilities' => $tokenResult['accessToken']->abilities,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('currentAccessToken');
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        ActivityLog::record('auth.api_logout', $request->user());

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
        ]);
    }
}

