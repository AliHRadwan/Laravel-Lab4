<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if (! $user) return response()->json(['message' => 'Invalid credentials'], 401);
        
        if (! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid password'], 401);
        }

        $token = $user->createToken($user->name . "_token")->plainTextToken;
        return response()->json([[
            'message' => 'Login successful',
            'user' => $user,
            '_token' => $token
        ]]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        $user ->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
