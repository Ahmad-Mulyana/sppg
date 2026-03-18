<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bapsd extends Model
{
    protected $guarded = [];
    protected $casts = [
        'tanggal_referensi' => 'date',
        'periode_berakhir' => 'date',
        'periode_lanjut' => 'date',
    ];
}
