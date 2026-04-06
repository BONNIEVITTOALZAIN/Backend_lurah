<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi ketat: batasi panjang input untuk mencegah payload besar (ReDoS / buffer abuse)
        $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:128',
        ]);

        // Cari user \u2014 hindari user enumeration: selalu pesan error generik
        $user = User::where('username', $request->username)->first();

        // Gunakan pesan generik agar penyerang tidak tahu apakah username ada
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah',
            ], 401);
        }

        // Cek akun aktif
        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak aktif. Hubungi administrator.',
            ], 403);
        }

        // Hapus token lama (opsional: satu sesi per user)
        // $user->tokens()->delete();

        // Buat token baru dengan expiry (diatur di config/sanctum.php)
        $token = $user->createToken('api-token')->plainTextToken;

        ActivityLog::log('login', "User login: {$user->username}");

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token'   => $token,
            'role'    => $user->role,
            'user'    => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        ActivityLog::log('logout', "User logout: {$request->user()->username}");

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }
}
