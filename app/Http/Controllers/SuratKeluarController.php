<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SuratKeluarController extends Controller
{
    // Whitelist field yang boleh diupdate (cegah mass assignment attack)
    private const FILLABLE_FIELDS = [
        'nomor_surat', 'tujuan', 'asal_instansi', 'tanggal_surat',
        'perihal', 'isi_singkat', 'sifat', 'penandatangan',
        'tembusan', 'jabatan_pengirim_id', 'status',
    ];

    // GET semua Surat Keluar (dengan pagination)
    public function index(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 15), 100);
        $data = SuratKeluar::with(['jabatanPengirim', 'user'])
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    // STORE Surat Keluar + File Upload
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_surat'        => 'required|string|max:100',
            'tujuan'             => 'required|string|max:255',
            'asal_instansi'      => 'nullable|string|max:255',
            'tanggal_surat'      => 'required|date',
            'perihal'            => 'required|string|max:500',
            'isi_singkat'        => 'nullable|string|max:1000',
            'sifat'              => 'nullable|string|max:50',
            'penandatangan'      => 'nullable|string|max:255',
            'tembusan'           => 'nullable|string|max:500',
            'jabatan_pengirim_id' => 'nullable|exists:jabatans,id',
            // Validasi file: hanya PDF asli, maks 2MB
            'file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
                function ($attribute, $value, $fail) {
                    if ($value->getMimeType() !== 'application/pdf') {
                        $fail('File harus berupa PDF yang valid.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $filePath = $request->file('file')->store('surat_keluar', 'public');

        $surat = SuratKeluar::create([
            'nomor_surat'        => $request->nomor_surat,
            'tujuan'             => $request->tujuan,
            'asal_instansi'      => $request->asal_instansi,
            'tanggal_surat'      => $request->tanggal_surat,
            'perihal'            => $request->perihal,
            'isi_singkat'        => $request->isi_singkat,
            'sifat'              => $request->sifat,
            'penandatangan'      => $request->penandatangan,
            'tembusan'           => $request->tembusan,
            'file_path'          => $filePath,
            'jabatan_pengirim_id' => $request->jabatan_pengirim_id,
            'user_id'            => Auth::id(),
            'status'             => 'draft',
        ]);

        ActivityLog::log('surat_keluar_created', "Surat keluar dibuat: {$surat->nomor_surat}");

        return response()->json([
            'success' => true,
            'message' => 'Surat keluar berhasil dibuat',
            'data'    => $surat,
        ], 201);
    }

    // SHOW detail Surat Keluar
    public function show($id)
    {
        $surat = SuratKeluar::with(['jabatanPengirim', 'user'])->find($id);

        if (!$surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $surat,
        ]);
    }

    // UPDATE Surat Keluar — whitelist field eksplisit
    public function update(Request $request, $id)
    {
        $surat = SuratKeluar::find($id);

        if (!$surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nomor_surat'        => 'sometimes|string|max:100',
            'tujuan'             => 'sometimes|string|max:255',
            'asal_instansi'      => 'nullable|string|max:255',
            'tanggal_surat'      => 'sometimes|date',
            'perihal'            => 'sometimes|string|max:500',
            'isi_singkat'        => 'nullable|string|max:1000',
            'sifat'              => 'nullable|string|max:50',
            'penandatangan'      => 'nullable|string|max:255',
            'tembusan'           => 'nullable|string|max:500',
            'jabatan_pengirim_id' => 'nullable|exists:jabatans,id',
            'status'             => 'nullable|in:draft,dikirim,ditolak,selesai',
            'file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:2048',
                function ($attribute, $value, $fail) {
                    if ($value && $value->getMimeType() !== 'application/pdf') {
                        $fail('File harus berupa PDF yang valid.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Whitelist-only — tidak pakai $request->all() atau $request->except()
        $data = $request->only(self::FILLABLE_FIELDS);

        if ($request->hasFile('file')) {
            if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
                Storage::disk('public')->delete($surat->file_path);
            }
            $data['file_path'] = $request->file('file')->store('surat_keluar', 'public');
        }

        $surat->update($data);

        ActivityLog::log('surat_keluar_updated', "Surat keluar diupdate: {$surat->nomor_surat}");

        return response()->json([
            'success' => true,
            'message' => 'Surat keluar berhasil diperbarui',
            'data'    => $surat->fresh(['jabatanPengirim', 'user']),
        ]);
    }

    // DELETE Surat Keluar
    public function destroy($id)
    {
        $surat = SuratKeluar::find($id);

        if (!$surat) {
            return response()->json([
                'success' => false,
                'message' => 'Surat tidak ditemukan',
            ], 404);
        }

        if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
            Storage::disk('public')->delete($surat->file_path);
        }

        $suratNumber = $surat->nomor_surat;
        $surat->delete();

        ActivityLog::log('surat_keluar_deleted', "Surat keluar dihapus: {$suratNumber}");

        return response()->json([
            'success' => true,
            'message' => 'Surat keluar berhasil dihapus',
        ]);
    }

    // Preview dokumen inline PDF
    public function preview($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if (!$surat->file_path || !Storage::disk('public')->exists($surat->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        $filePath = Storage::disk('public')->path($surat->file_path);

        // Validasi MIME nyata dari server sebelum serve
        if (mime_content_type($filePath) !== 'application/pdf') {
            abort(415, 'Tipe file tidak valid');
        }

        return response()->file($filePath, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="surat-' . $surat->id . '.pdf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Download dokumen utama
    public function downloadFile($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if (!$surat->file_path || !Storage::disk('public')->exists($surat->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan',
            ], 404);
        }

        $fullPath = Storage::disk('public')->path($surat->file_path);

        // Validasi MIME sebelum download
        if (mime_content_type($fullPath) !== 'application/pdf') {
            abort(415, 'Tipe file tidak valid');
        }

        $safeFilename = 'surat-keluar-' . Str::slug($surat->nomor_surat) . '.pdf';

        return response()->download($fullPath, $safeFilename);
    }
}
