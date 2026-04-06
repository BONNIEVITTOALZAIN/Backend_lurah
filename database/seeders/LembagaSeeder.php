<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LembagaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lembagas')->insert([
            'nama_lembaga' => 'Sekolah Tinggi Ilmu Kesehatan Siti Khadijah Palembang',
            'email' => 'admin@stik-sitikhadijah.ac.id',
            'alamat' => 'Jl. Demang Lebar Daun, Lorok Pakjo, Ilir Barat I, Palembang',
            'telepon' => '(0711) 315010',
            'website' => 'https://stik-sitikhadijah.ac.id/',
            'kota' => 'Palembang',
            'provinsi' => 'Sumatera Selatan',
            'kepala_kantor' => 'Belum Diinput',
            'nip_kepala_kantor' => '-',
            'jabatan' => 'Ketua STIKES',
            'logo' => null,
            'tahun' => date('Y'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
