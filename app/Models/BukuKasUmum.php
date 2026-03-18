<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuKasUmum extends Model
{
    use HasFactory;

    protected $table = 'buku_kas_umum';

    protected $fillable = [
        'bulan',
        'tanggal',
        'no_bukti',
        'uraian_transaksi',
        'debet',
        'kredit',
        'saldo',
    ];
}
