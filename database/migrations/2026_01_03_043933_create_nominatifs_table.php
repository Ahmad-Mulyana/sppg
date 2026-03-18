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
        Schema::create('nominatifs', function (Blueprint $table) {
            $table->id();
            // Relasi ke Jenis Pekerjaan
            $table->foreignId('jenis_pekerjaan_id')->constrained('jenis_pekerjaans');

            $table->string('nama_personil')->nullable(); // Nama orangnya
            $table->date('tanggal_mulai'); // Penanda periode (Tanggal hari pertama dari 10 hari)

            // Kolom Input Manual
            $table->decimal('dana_kesehatan', 15, 2)->default(0); // Default 0 atau 68000 nanti diatur
            $table->decimal('tk', 15, 2)->default(0); // Tunjangan Kesehatan?
            $table->decimal('pj', 15, 2)->default(0); // Penanggung Jawab?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nominatifs');
    }
};
