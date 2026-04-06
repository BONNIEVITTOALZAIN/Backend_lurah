<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluars';

    protected $fillable = [
        'nomor_surat',
        'tujuan',
        'asal_instansi',
        'tanggal_surat',
        'perihal',
        'isi_singkat',
        'sifat',
        'penandatangan',
        'tembusan',
        'file_path',
        'status',
        'user_id',
        'jabatan_pengirim_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function jabatanPengirim()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_pengirim_id');
    }
}
