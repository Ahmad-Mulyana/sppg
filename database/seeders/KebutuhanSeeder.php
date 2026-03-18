<?php

namespace Database\Seeders;

use App\Models\Kebutuhan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KebutuhanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'ANAK BALITA, SISWA TK PAUD SD-MI KELAS 1-3',
                'anggaran' => 8000
            ],
            [
                'nama' => 'SD SMP SMA',
                'anggaran' => 10000
            ],
            [
                'nama' => 'OPERASIONAL',
                'anggaran' => 3000
            ],
            [
                'nama' => 'INSENTIF',
                'anggaran' => 6000000
            ],
        ];

        foreach ($data as $item) {
            Kebutuhan::create($item);
        }
    }
}
