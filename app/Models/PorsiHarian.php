<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PorsiHarian extends Model
{
    use HasFactory;

    protected $fillable = ['kebutuhan_id', 'tanggal', 'jumlah_porsi'];

    // Relasi kebalikannya
    public function kebutuhan()
    {
        return $this->belongsTo(Kebutuhan::class);
    }
}
