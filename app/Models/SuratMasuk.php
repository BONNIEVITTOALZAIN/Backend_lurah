<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuks';

    protected $fillable = [
        'nomor_surat',
        'pengirim',
        'asal_instansi',
        'email_pengirim',
        'tanggal_surat',
        'perihal',
        'klasifikasi_surat',
        'sifat',
        'file_path',
        'status',
        'keterangan'
    ];




    /**
     * Surat masuk memiliki banyak disposisi
     */

}
