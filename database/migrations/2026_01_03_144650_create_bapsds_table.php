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
        Schema::create('bapsds', function (Blueprint $table) {
            $table->id();
            // Data Dinamis (Input User)
            $table->string('nomor_surat'); // ".../BAPSD/IX/2025"
            $table->decimal('sisa_dana', 15, 2); // "Rp 163.500.000"

            // Data Statis (Hitungan Sistem berdasarkan input tanggal referensi)
            $table->date('tanggal_referensi'); // Tanggal Mulai Nominatif (misal: 29 Dec)
            $table->date('periode_berakhir');  // Hitungan hari ke-10 (misal: 09 Jan)
            $table->date('periode_lanjut');    // Hitungan hari kerja berikutnya (misal: 12 Jan)

            // Data Penanda Tangan (Dinamis Input User)
            $table->string('nama_yayasan');      // Pihak Pertama
            $table->string('nama_kepala_sppg');  // Mengetahui
            $table->string('nama_staf_akun');    // Pihak Kedua
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bapsds');
    }
};
