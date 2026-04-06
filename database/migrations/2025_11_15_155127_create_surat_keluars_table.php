<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100);
            // Nomor surat yang dikeluarkan instansi

            $table->string('tujuan');
            // Tujuan/sasaran surat

            $table->string('asal_instansi')->nullable();
            // Nama instansi pengirim (jika kolaborasi)

            $table->date('tanggal_surat');
            // Tanggal pembuatan surat

            $table->string('perihal');
            // Judul surat

            $table->text('isi_singkat')->nullable();
            // Isi singkat

            $table->string('sifat')->nullable();
            // Biasa / Penting / Segera / Rahasia

            $table->string('penandatangan')->nullable();
            // Nama penandatangan surat

            $table->text('tembusan')->nullable();
            // Tembusan

            $table->string('file_path')->nullable();
            // File PDF surat keluar

            $table->enum('status', ['draft', 'dikirim', 'ditolak'])
                ->default('draft');
            // Status surat keluar

            $table->unsignedBigInteger('user_id')->nullable();
            // User yang membuat surat

            $table->unsignedBigInteger('jabatan_pengirim_id')->nullable();
            // Penandatangan berdasarkan jabatan


            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('jabatan_pengirim_id')->references('id')->on('jabatans')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
