<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * List semua user
     */
    public function index()
    {
        $users = User::with(['role', 'jabatan'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar user berhasil diambil',
            'data' => $users
        ]);
    }

    /**
     * Detail user
     */
    public function show($id)
    {
        $user = User::with(['role', 'jabatan'])->find($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail user berhasil diambil',
            'data' => $user
        ]);
    }

    /**
     * Tambah user baru
     */
    public function createUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'           => 'required|string|max:255',
            'username'       => 'required|string|max:100|unique:users,username|alpha_dash',
            'password'       => 'required|string|min:8|max:128',
            'role_id'        => 'required|exists:roles,id',
            'jabatan_id'     => 'nullable|exists:jabatans,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = User::create([
                'name'           => $request->name,
                'username'       => $request->username,
                'password'       => Hash::make($request->password),
                'role_id'        => $request->role_id,
            ]);

            ActivityLog::log('user_created', "User baru dibuat: {$user->name}");

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data'    => $user->makeHidden(['password']),
            ]);
        } catch (\Exception $e) {
            // Jangan expose pesan exception internal ke user
            report($e); // Catat ke log Laravel
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat user. Hubungi administrator.',
            ], 500);
        }
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:100|alpha_dash|unique:users,username,' . $id,
            'role_id'    => 'required|exists:roles,id',
            'jabatan_id' => 'nullable|exists:jabatans,id',
            'password'   => 'nullable|string|min:8|max:128',
            'is_active'  => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            $user->update([
                'name'           => $request->name,
                'username'       => $request->username,
                'role_id'        => $request->role_id,
                'jabatan_id'     => $request->jabatan_id,
                'is_active'      => $request->is_active,
            ]);

            if ($request->filled('password')) {
                $user->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            ActivityLog::log(
                'user_updated',
                "User diperbarui: {$user->name}"
            );

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diperbarui',
                'data'    => $user->makeHidden(['password']),
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui user. Hubungi administrator.',
            ], 500);
        }
    }

    /**
     * Hapus user
     */
    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);

            // Cegah user menghapus dirinya sendiri
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun sendiri'
                ], 403);
            }

            $nama = $user->name;
            $user->delete();

            ActivityLog::log('user_deleted', "User dihapus: {$nama}");

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user. Hubungi administrator.',
            ], 500);
        }
    }
}
