<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Buat akun baru.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        event(new Registered($user));

        return response()->json([
            'message' => 'Akun berhasil dibuat',
            'data' => new UserResource($user),
        ], 201);
    }

    /**
     * Cek email dan password, lalu berikan token Sanctum.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $guard = Auth::guard('web');

        if (! $guard->validate($request->validated())) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        /** @var User $user */
        $user = $guard->getLastAttempted();

        return response()->json([
            'message' => 'Login berhasil',
            'data' => [
                'user' => new UserResource($user),
                'token' => $user->createToken('api')->plainTextToken,
            ],
        ]);
    }

    /**
     * Data user yang sedang login.
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Data user',
            'data' => new UserResource($request->user()),
        ]);
    }

    /**
     * Hapus token yang sedang dipakai, atau akhiri session kalau login lewat halaman web.
     */
    public function logout(Request $request): Response
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        } else {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->noContent();
    }
}
