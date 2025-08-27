<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // POST /api/auth/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Невалидни данни.'], 422);
        }

        // токен за API
        $token = $user->createToken('web')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'is_admin' => (bool)$user->is_admin,
            ],
        ]);
    }

    // POST /api/auth/logout
    public function logout(Request $request)
    {
        // само текущия токен
        $request->user()->currentAccessToken()->delete();
        return response()->json([], 204);
    }

    // GET /api/auth/me
    public function me(Request $request)
    {
        $u = $request->user();
        return response()->json([
            'id'       => $u->id,
            'name'     => $u->name,
            'email'    => $u->email,
            'is_admin' => (bool)$u->is_admin,
        ]);
    }
}
