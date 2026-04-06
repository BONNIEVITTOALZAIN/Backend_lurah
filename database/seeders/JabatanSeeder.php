<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        // LEVEL 1
        $ketuaId = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Ketua'
        ]);

        // LEVEL 2
        $wakil1 = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Wakil Ketua I'
        ]);

        $wakil2 = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Wakil Ketua II'
        ]);

        // LEVEL 3 — Kepala Unit
        $kepalaBauk = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Kepala BAUK'
        ]);

        $kepalaBaak = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Kepala BAAK'
        ]);

        $kepalaProdi = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Kepala Prodi'
        ]);

        // LEVEL 4 — Staf
        DB::table('jabatans')->insert([
            [
                'nama_jabatan' => 'Staf Administrasi'
            ],
            [
                'nama_jabatan' => 'Staf Akademik'
            ],
            [
                'nama_jabatan' => 'Staf Prodi'
            ],
        ]);
    }
}
