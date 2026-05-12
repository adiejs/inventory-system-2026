<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi Gagal', 422, $validator->errors());
        }

        // 2. Cek Kredensial
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse('Email atau password salah', 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        // 3. Cek apakah akun aktif (Penting untuk keamanan toko jika kasir resign)
        if (!$user->is_active) {
            // Logout kembali agar sesi bersih
            Auth::logout(); 
            return $this->errorResponse('Akun Anda dinonaktifkan. Hubungi Admin.', 403);
        }

        // 4. Generate Sanctum Token
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Kembalikan Response
        return $this->successResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(), // Ambil array role pakai Spatie
            ],
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 'Login berhasil');
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Logout berhasil');
    }
}