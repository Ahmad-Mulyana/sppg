<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanPenggunaan extends Model
{
    use HasFactory;

    // Buka semua akses input
    protected $guarded = [];

    // Pastikan tanggal dibaca sebagai objek Carbon
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_ttd'   => 'date',
    ];
}
