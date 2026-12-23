<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate login data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Find user by email
        $user = User::query()->where('email', $request->email)->first();

        // 3. Check user and password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        // 4. Create Sanctum token
        $token = $user->createToken('postman-token')->plainTextToken;

        // 5. Return token
        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ]);
    }
}
