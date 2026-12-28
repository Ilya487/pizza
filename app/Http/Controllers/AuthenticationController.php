<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->safe()->except('login');
        $data['name'] = $request->login;

        User::create($data);
        return response()->json(['message' => 'User registered successfully']);
    }

    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->validated()))
            return response()->json(['message' => 'Invalid credentials'], 401);

        $user = Auth::user();
        $token = $user->createToken(name: 'api_token', expiresAt: now()->plus(hours: 1))->plainTextToken;

        return response()->json([
            'user' => $user->toResource(),
            'token' => $token
        ]);
    }

    public function logout()
    {
        Auth::user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function user(Request $request)
    {
        return $request->user()->toResource();
    }
}
