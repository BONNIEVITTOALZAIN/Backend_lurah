<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    /**
     * GET semua jabatan (termasuk relasi parent)
     */
    public function index()
    {
        $data = Jabatan::orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * STORE jabatan baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_jabatan' => 'required|string|max:150'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $jabatan = Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan
        ]);

        ActivityLog::log(
            'jabatan_created',
            "Jabatan ditambahkan: {$jabatan->nama_jabatan} (ID: {$jabatan->id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil ditambahkan',
            'data' => $jabatan
        ]);
    }

    /**
     * GET satu jabatan
     */
    public function show($id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Jabatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $jabatan
        ]);
    }

    /**
     * UPDATE jabatan
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Jabatan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_jabatan' => 'required|string|max:150'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan
        ]);

        ActivityLog::log(
            'jabatan_updated',
            "Jabatan diupdate: {$jabatan->nama_jabatan} (ID: {$jabatan->id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil diperbarui',
            'data' => $jabatan
        ]);
    }

    /**
     * DELETE jabatan
     */
    public function destroy($id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Jabatan tidak ditemukan'
            ], 404);
        }



        $namaJabatan = $jabatan->nama_jabatan;
        $jabatan->delete();

        ActivityLog::log(
            'jabatan_deleted',
            "Jabatan dihapus: {$namaJabatan} (ID: {$id})"
        );

        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil dihapus'
        ]);
    }
}
