<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Resource\PesananResource;

class TokenController extends Controller
{
    // Login: menukar email dan kata sandi dengan token.
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();
        
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah.',], 401);
        }

        $token = $user->createToken(
                    'postman',
                    ['pesanan:baca'],
                    now()->addHour
                )->plainTextToken;
        
        return response()->json(['token' => $token]);
    }
    
    // Logout: mencabut token yang dipakai pada permintaan ini.
    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Token dicabut.']);
    }

    public function index()
    {
        return PesananResource::collection(Pesanan::latest()->get());
    }
}
