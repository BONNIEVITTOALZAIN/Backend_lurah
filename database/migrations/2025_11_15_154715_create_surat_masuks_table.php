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
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100);
            $table->string('pengirim');
            $table->string('asal_instansi')->nullable();
            $table->string('email_pengirim')->nullable();
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->string('klasifikasi_surat')->nullable();
            $table->string('sifat')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['draft', 'diproses', 'selesai', 'ditolak', 'ditindaklanjuti'])
                ->default('draft');
            $table->string('keterangan', 500)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_masuks');
    }
};
