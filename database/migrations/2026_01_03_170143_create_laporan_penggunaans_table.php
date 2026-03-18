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
        Schema::create('laporan_penggunaans', function (Blueprint $table) {
            $table->id();
            // 1. Header & Identitas
            $table->string('nomor_surat');          // 01/LPA/V/2025
            $table->date('tanggal_mulai');          // Untuk hitung periode 10 hari
            $table->string('nama_penanggung_jawab'); // Nama di atas & TTD Kepala SPPG
            $table->string('nama_yayasan_sppg');    // Yayasan/SPPG

            // 2. Rincian Keuangan (Input User)
            // Kita hanya simpan AJUAN dan REALISASI. Sisa & Total dihitung sistem.
            $table->decimal('bahan_baku_ajuan', 15, 2);
            $table->decimal('bahan_baku_realisasi', 15, 2);

            $table->decimal('operasional_ajuan', 15, 2);
            $table->decimal('operasional_realisasi', 15, 2);

            $table->decimal('sewa_ajuan', 15, 2);
            $table->decimal('sewa_realisasi', 15, 2);

            // 3. Keterangan & Tanda Tangan
            $table->string('no_rekening');      // Virtual Account
            $table->string('kota');             // Depok
            $table->date('tanggal_ttd');        // Tanggal tanda tangan
            $table->string('nama_pihak_pertama'); // Yayasan
            $table->string('nama_pihak_kedua');   // Staf Akuntansi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_penggunaans');
    }
};
