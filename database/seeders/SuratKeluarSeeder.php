<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Jabatan;

class SuratKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::where('username', 'adminsurat01')->value('id');
        $jabatanId = Jabatan::where('nama_jabatan', 'Ketua')->value('id');

        $suratKeluar = [
            [
                'nomor_surat' => '001/OUT/2025',
                'tujuan' => 'Universitas Sriwijaya',
                'asal_instansi' => 'STIK Siti Khadijah',
                'tanggal_surat' => '2025-02-15',
                'perihal' => 'Balasan Kerjasama',
                'isi_singkat' => 'Menyatakan setuju untuk mengadakan kerjasama akademik.',
                'sifat' => 'Biasa',
                'penandatangan' => 'Ketua STIKES',
                'tembusan' => 'Wakil Ketua I, Kepala BAUK',
                'file_path' => 'surat_keluar/out_001.pdf',
                'status' => 'dikirim',
                'user_id' => $userId,
                'jabatan_pengirim_id' => $jabatanId,
            ],
            [
                'nomor_surat' => '002/OUT/2025',
                'tujuan' => 'Dinas Pendidikan Kota Palembang',
                'asal_instansi' => 'STIK Siti Khadijah',
                'tanggal_surat' => '2025-02-16',
                'perihal' => 'Konfirmasi Kehadiran Rapat',
                'isi_singkat' => 'Ketua STIKES akan hadir pada rapat koordinasi.',
                'sifat' => 'Biasa',
                'penandatangan' => 'Ketua STIKES',
                'tembusan' => '-',
                'file_path' => 'surat_keluar/out_002.pdf',
                'status' => 'draft',
                'user_id' => $userId,
                'jabatan_pengirim_id' => $jabatanId,
            ]
        ];

        foreach ($suratKeluar as $surat) {
            DB::table('surat_keluars')->insert(array_merge($surat, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }
    }
}
