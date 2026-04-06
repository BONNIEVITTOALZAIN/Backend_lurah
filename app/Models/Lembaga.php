<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lembaga extends Model
{
    protected $table = 'lembagas';

    protected $fillable = [
        'nama_lembaga',
        'email',
        'alamat',
        'telepon',
        'website',
        'kota',
        'provinsi',
        'kepala_kantor',
        'nip_kepala_kantor',
        'jabatan',
        'logo',
        'tahun'
    ];
}
