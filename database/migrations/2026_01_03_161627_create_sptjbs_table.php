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
        Schema::create('sptjbs', function (Blueprint $table) {
            $table->id();
            // Data Personil
            $table->string('nama_yang_bertandatangan');
            // Jabatan tidak perlu disimpan di DB karena statis sesuai request

            // Data Keuangan
            $table->decimal('jumlah_penerimaan', 15, 2);
            $table->decimal('jumlah_pengeluaran', 15, 2);
            $table->decimal('sisa_dana', 15, 2); // Hasil kalkulasi otomatis

            // Data Lokasi & Waktu
            $table->string('kota_surat');    // Contoh: Depok
            $table->date('tanggal_surat');   // Contoh: 18 Januari 2029
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sptjbs');
    }
};
