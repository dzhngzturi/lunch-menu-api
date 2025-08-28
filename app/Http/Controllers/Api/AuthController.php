<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // POST /api/login   (или /api/auth/login според routes/api.php)
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Невалидни данни за вход.'
            ], 401); // <- правилно: Unauthorized
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer', // <- яснота за клиента
            'user' => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'is_admin' => (bool) $user->is_admin,
            ],
        ], 201); // <- Created (създадохме нов токен)
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();
        return response()->noContent(); // <- 204 без тяло
    }

    // (по желание) POST /api/logout-all
    public function logoutAll(Request $request)
    {
        $request->user()?->tokens()->delete();
        return response()->noContent(); // <- 204
    }

    // GET /api/me
    public function me(Request $request)
    {
        $u = $request->user();
        return response()->json([
            'data' => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'is_admin' => (bool) $u->is_admin,
            ]
        ], 200);
    }
}
