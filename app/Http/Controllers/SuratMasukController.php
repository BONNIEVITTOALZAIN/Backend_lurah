<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SuratMasukController extends Controller
{
    // Whitelist field yang boleh diupdate (cegah mass assignment attack)
    private const FILLABLE_FIELDS = [
        'nomor_surat', 'pengirim', 'asal_instansi', 'email_pengirim',
        'tanggal_surat', 'perihal', 'klasifikasi_surat', 'sifat',
        'status', 'keterangan',
    ];

    // LIST (dengan pagination agar tidak dump semua data sekaligus)
    public function index(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 15), 100); // maks 100/halaman
        $data = SuratMasuk::orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_surat'       => 'required|string|max:100',
            'pengirim'          => 'required|string|max:255',
            'asal_instansi'     => 'nullable|string|max:255',
            'email_pengirim'    => 'nullable|email|max:255',
            'tanggal_surat'     => 'required|date',
            'perihal'           => 'required|string|max:500',
            'klasifikasi_surat' => 'nullable|string|max:100',
            'sifat'             => 'nullable|string|max:50',
            'keterangan'        => 'nullable|string|max:1000',
            // Validasi file: hanya PDF, maks 2MB
            // mimes: cek ekstensi, setelah itu file() cek MIME type asli dari server
            'file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
                // Cek MIME type nyata dari server (bukan hanya ekstensi)
                function ($attribute, $value, $fail) {
                    $realMime = $value->getMimeType();
                    if ($realMime !== 'application/pdf') {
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

        $filePath = $request->file('file')->store('surat_masuk', 'public');

        $surat = SuratMasuk::create([
            'nomor_surat'       => $request->nomor_surat,
            'pengirim'          => $request->pengirim,
            'asal_instansi'     => $request->asal_instansi,
            'email_pengirim'    => $request->email_pengirim,
            'tanggal_surat'     => $request->tanggal_surat,
            'perihal'           => $request->perihal,
            'klasifikasi_surat' => $request->klasifikasi_surat,
            'sifat'             => $request->sifat,
            'file_path'         => $filePath,
            'status'            => 'draft',
            'keterangan'        => $request->keterangan,
        ]);

        ActivityLog::log('surat_masuk_created', "Surat masuk dibuat: {$surat->nomor_surat}");

        return response()->json([
            'success' => true,
            'message' => 'Surat masuk berhasil dibuat',
            'data'    => $surat,
        ], 201);
    }

    // DETAIL
    public function show($id)
    {
        $surat = SuratMasuk::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $surat,
        ]);
    }

    // PREVIEW FILE
    public function preview($id)
    {
        $surat = SuratMasuk::findOrFail($id);

        if (!$surat->file_path || !Storage::disk('public')->exists($surat->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        $filePath = Storage::disk('public')->path($surat->file_path);

        // Pastikan file benar-benar PDF sebelum serve (cegah file berbahaya yang lolos)
        $realMime = mime_content_type($filePath);
        if ($realMime !== 'application/pdf') {
            abort(415, 'Tipe file tidak valid');
        }

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="surat-' . $surat->id . '.pdf"',
            'X-Content-Type-Options' => 'nosniff', // cegah MIME sniffing
        ]);
    }

    // UPDATE — whitelist field eksplisit, cegah mass assignment
    public function update(Request $request, $id)
    {
        $surat = SuratMasuk::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nomor_surat'       => 'sometimes|string|max:100',
            'pengirim'          => 'sometimes|string|max:255',
            'asal_instansi'     => 'nullable|string|max:255',
            'email_pengirim'    => 'nullable|email|max:255',
            'tanggal_surat'     => 'sometimes|date',
            'perihal'           => 'sometimes|string|max:500',
            'klasifikasi_surat' => 'nullable|string|max:100',
            'sifat'             => 'nullable|string|max:50',
            'status'            => 'sometimes|in:draft,diproses,selesai,ditolak,ditindaklanjuti',
            'keterangan'        => 'nullable|string|max:1000',
            'file'              => [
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

        // Whitelist-only — tidak gunakan $request->except() agar tidak ada field liar masuk
        $dataToUpdate = $request->only(self::FILLABLE_FIELDS);

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
                Storage::disk('public')->delete($surat->file_path);
            }
            $dataToUpdate['file_path'] = $request->file('file')->store('surat_masuk', 'public');
        }

        $surat->update($dataToUpdate);

        ActivityLog::log('surat_masuk_updated', "Surat masuk diupdate: {$surat->nomor_surat}");

        return response()->json([
            'success' => true,
            'message' => 'Surat masuk berhasil diperbarui',
            'data'    => $surat->fresh(),
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $surat = SuratMasuk::findOrFail($id);

        if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
            Storage::disk('public')->delete($surat->file_path);
        }

        $nomorSurat = $surat->nomor_surat;
        $surat->delete();

        ActivityLog::log('surat_masuk_deleted', "Surat masuk dihapus: {$nomorSurat}");

        return response()->json([
            'success' => true,
            'message' => 'Surat masuk berhasil dihapus',
        ]);
    }

    // DOWNLOAD FILE
    public function downloadFile($id)
    {
        $surat = SuratMasuk::findOrFail($id);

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

        return response()->download($fullPath, 'surat-masuk-' . $surat->id . '.pdf');
    }
}
