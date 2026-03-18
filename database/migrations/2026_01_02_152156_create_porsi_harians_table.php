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
        Schema::create('porsi_harians', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel kebutuhans (Jika master dihapus, data ini ikut terhapus)
            $table->foreignId('kebutuhan_id')->constrained('kebutuhans')->onDelete('cascade');
            $table->date('tanggal');
            $table->integer('jumlah_porsi')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('porsi_harians');
    }
};
