<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Nominatif extends Model
{
    use HasFactory;
    protected $guarded = [];

    // Ke atas (Jenis Pekerjaan)
    public function jenis_pekerjaan()
    {
        return $this->belongsTo(JenisPekerjaan::class);
    }

    // Ke bawah (Detail Upah Harian)
    public function upah_harians()
    {
        return $this->hasMany(NominatifUpahHarian::class);
    }
}
