<?php

namespace Database\Seeders;

use App\Models\JenisPekerjaan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JenisPekerjaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['urutan' => 1, 'nama_pekerjaan' => 'Asisten Lapangan'],
            ['urutan' => 2, 'nama_pekerjaan' => 'Persiapan Bahan'],
            ['urutan' => 3, 'nama_pekerjaan' => 'Pengolahan Bahan Makanan (Bagian Memasak)'],
            ['urutan' => 4, 'nama_pekerjaan' => 'Pemorsian'],
            ['urutan' => 5, 'nama_pekerjaan' => 'Distribusi'],
            ['urutan' => 6, 'nama_pekerjaan' => 'Keamanan'],
            ['urutan' => 7, 'nama_pekerjaan' => 'Petugas Kebersihan'],
            ['urutan' => 8, 'nama_pekerjaan' => 'Pencuci Alat Makan'],
        ];

        foreach ($data as $item) {
            JenisPekerjaan::create($item);
        }
    }
}
