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
        Schema::create('nominatif_upah_harians', function (Blueprint $table) {
            $table->id();
            // Relasi ke Header Nominatif
            $table->foreignId('nominatif_id')->constrained('nominatifs')->onDelete('cascade');

            $table->date('tanggal'); // Tanggal spesifik
            $table->decimal('upah', 15, 2)->default(0); // Nominal upah hari itu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nominatif_upah_harians');
    }
};
