<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        /** @var User|null $user */
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Невалидни данни за вход.'], 401);
        }

        // Създаване на токен
        $token = $user->createToken('api')->plainTextToken;

        // Вече разчитаме само на 'role' и 'is_active'
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user' => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,          // 'admin' | 'staff'
                'is_active' => (bool) $user->is_active,
            ],
        ], 200);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();
        return response()->noContent(); // 204
    }

    // POST /api/logout-all
    public function logoutAll(Request $request)
    {
        $request->user()?->tokens()->delete();
        return response()->noContent(); // 204
    }

    // GET /api/me
    public function me(Request $request)
    {
        /** @var User $u */
        $u = $request->user();

        return response()->json([
            'user' => [
                'id'        => $u->id,
                'name'      => $u->name,
                'email'     => $u->email,
                'role'      => $u->role,            // 'admin' | 'staff'
                'is_active' => (bool) $u->is_active,
            ],
        ], 200);
    }
}
