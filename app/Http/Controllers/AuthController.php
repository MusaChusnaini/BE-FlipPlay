<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique'    => 'Email sudah terdaftar.',
            'password.min'    => 'Kata sandi minimal 8 karakter.',
        ]);

        // Role otomatis 'user' dari default database (tidak diambil dari request)
        $user = User::create([
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user'    => $user->fresh()
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $token = auth('api')->attempt($credentials);

        if (!$token) {
            return response()->json([
                'message' => 'Email atau kata sandi salah.'
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => auth('api')->user()
        ], 200);
    }

    public function me()
    {
        return response()->json([
            'user' => auth('api')->user()
        ], 200);
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ], 200);
    }
}
