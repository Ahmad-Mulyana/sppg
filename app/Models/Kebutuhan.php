<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kebutuhan extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'anggaran'];

    // Relasi: Satu kebutuhan punya banyak porsi harian
    public function porsi_harians()
    {
        return $this->hasMany(PorsiHarian::class);
    }
}
