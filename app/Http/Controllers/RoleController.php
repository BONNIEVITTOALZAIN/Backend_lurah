<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * GET: semua roles
     */
    public function index()
    {
        $roles = Role::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $roles
        ]);
    }

    /**
     * POST: Tambah role baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:roles,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $role = Role::create([
            'name' => $request->name
        ]);

        ActivityLog::log(
            'role_created',
            "Role dibuat: {$role->name} (ID: {$role->id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil ditambahkan',
            'data' => $role
        ]);
    }

    /**
     * GET: Detail satu role
     */
    public function show($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan'
            ], 404);
        }


        return response()->json([
            'success' => true,
            'data' => $role
        ]);
    }

    /**
     * PUT: Update role
     */
    public function update(Request $request, $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:roles,name,' . $id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $role->update([
            'name' => $request->name
        ]);

        ActivityLog::log(
            'role_updated',
            "Role diperbarui: {$role->name} (ID: {$role->id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil diperbarui',
            'data' => $role
        ]);
    }

    /**
     * DELETE: Hapus role
     */
    public function destroy($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan'
            ], 404);
        }

        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak dapat dihapus karena sedang digunakan oleh user'
            ], 403);
        }

        $roleName = $role->name;
        $role->delete();

        ActivityLog::log(
            'role_deleted',
            "Role dihapus: {$roleName} (ID: {$id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil dihapus'
        ]);
    }
}
