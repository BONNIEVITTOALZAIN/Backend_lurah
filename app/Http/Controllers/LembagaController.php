<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LembagaController extends Controller
{
    public function index()
    {
        $data = Lembaga::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lembaga' => 'required|string|max:255',
            'email' => 'required|email',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'website' => 'nullable|string',
            'kota' => 'required|string',
            'provinsi' => 'required|string',
            'kepala_kantor' => 'required|string|max:255',
            'nip_kepala_kantor' => 'required|string|max:100',
            'jabatan' => 'required|string|max:150',
            'tahun' => 'required|digits:4',
            'logo' => 'nullable|string' 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $lembaga = Lembaga::create([
            'nama_lembaga' => $request->nama_lembaga,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'website' => $request->website,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kepala_kantor' => $request->kepala_kantor,
            'nip_kepala_kantor' => $request->nip_kepala_kantor,
            'jabatan' => $request->jabatan,
            'tahun' => $request->tahun,
            'logo' => $request->logo 
        ]);

        ActivityLog::log('lembaga_created', "Lembaga dibuat: {$lembaga->nama_lembaga}");

        return response()->json([
            'success' => true,
            'message' => 'Lembaga berhasil ditambahkan',
            'data' => $lembaga
        ]);
    }

    public function show($id)
    {
        $data = Lembaga::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Lembaga tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $lembaga = Lembaga::find($id);

        if (!$lembaga) {
            return response()->json([
                'success' => false,
                'message' => 'Lembaga tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_lembaga' => 'required|string|max:255',
            'email' => 'required|email',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'website' => 'nullable|string',
            'kota' => 'required|string',
            'provinsi' => 'required|string',
            'kepala_kantor' => 'required|string|max:255',
            'nip_kepala_kantor' => 'required|string|max:100',
            'jabatan' => 'required|string|max:150',
            'tahun' => 'required|digits:4',
            'logo' => 'nullable|string' 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $lembaga->update([
            'nama_lembaga' => $request->nama_lembaga,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'website' => $request->website,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kepala_kantor' => $request->kepala_kantor,
            'nip_kepala_kantor' => $request->nip_kepala_kantor,
            'jabatan' => $request->jabatan,
            'tahun' => $request->tahun,
            'logo' => $request->logo ?? $lembaga->logo
        ]);

        ActivityLog::log('lembaga_updated', "Lembaga diupdate: {$lembaga->nama_lembaga}");

        return response()->json([
            'success' => true,
            'message' => 'Lembaga berhasil diperbarui',
            'data' => $lembaga
        ]);
    }

    public function destroy($id)
    {
        $lembaga = Lembaga::find($id);

        if (!$lembaga) {
            return response()->json([
                'success' => false,
                'message' => 'Lembaga tidak ditemukan'
            ], 404);
        }

        $nama = $lembaga->nama_lembaga;
        $lembaga->delete();

        ActivityLog::log('lembaga_deleted', "Lembaga dihapus: {$nama}");

        return response()->json([
            'success' => true,
            'message' => 'Lembaga berhasil dihapus'
        ]);
    }
}
