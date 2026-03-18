<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sptjb extends Model
{
    use HasFactory;

    // KUNCI PERBAIKANNYA DI SINI:
    // Kita set $guarded kosong, artinya "Tidak ada kolom yang dilarang diisi".
    // Semua kolom boleh diisi (Mass Assignment).
    protected $guarded = [];

    // Opsional: Pastikan kolom tanggal dibaca sebagai Date oleh Laravel
    protected $casts = [
        'tanggal_surat' => 'date',
    ];
}
