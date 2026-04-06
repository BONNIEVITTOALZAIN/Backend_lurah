<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuratMasukSeeder extends Seeder
{
    public function run(): void
    {

        $suratMasuk = [
            [
                'nomor_surat' => '001/UNIV/2025',
                'pengirim' => 'Universitas Sriwijaya',
                'asal_instansi' => 'Rektorat UNSRI',
                'email_pengirim' => 'rektor@unsri.ac.id',
                'tanggal_surat' => '2025-02-10',
                'perihal' => 'Permohonan Kerjasama Akademik',
                'klasifikasi_surat' => 'Kerjasama',
                'sifat' => 'Penting',
                'file_path' => 'surat_masuk/001.pdf',
                'status' => 'diproses',
                'keterangan' => 'Menunggu disposisi ketua',
            ],
            [
                'nomor_surat' => '002/DISDIK/2025',
                'pengirim' => 'Dinas Pendidikan Kota Palembang',
                'asal_instansi' => 'DISDIK Palembang',
                'email_pengirim' => 'info@disdik-palembang.go.id',
                'tanggal_surat' => '2025-02-12',
                'perihal' => 'Undangan Rapat Koordinasi',
                'klasifikasi_surat' => 'Undangan',
                'sifat' => 'Segera',
                'file_path' => 'surat_masuk/002.pdf',
                'status' => 'draft',
                'keterangan' => null,
            ],
            [
                'nomor_surat' => '003/KEMENKES/2025',
                'pengirim' => 'Kementerian Kesehatan RI',
                'asal_instansi' => 'Direktorat Jenderal Nakes',
                'email_pengirim' => 'sekretariat@nakes.go.id',
                'tanggal_surat' => '2025-02-14',
                'perihal' => 'Permintaan Data Tenaga Kesehatan',
                'klasifikasi_surat' => 'Permintaan Data',
                'sifat' => 'Biasa',
                'file_path' => 'surat_masuk/003.pdf',
                'status' => 'ditindaklanjuti',
                'keterangan' => 'Menunggu data dari unit terkait',
            ],
        ];

        foreach ($suratMasuk as $surat) {
            DB::table('surat_masuks')->insert([
                'nomor_surat' => $surat['nomor_surat'],
                'pengirim' => $surat['pengirim'],
                'asal_instansi' => $surat['asal_instansi'],
                'email_pengirim' => $surat['email_pengirim'],
                'tanggal_surat' => $surat['tanggal_surat'],
                'perihal' => $surat['perihal'],
                'klasifikasi_surat' => $surat['klasifikasi_surat'],
                'sifat' => $surat['sifat'],
                'file_path' => $surat['file_path'],
                'status' => $surat['status'],
                'keterangan' => $surat['keterangan'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
