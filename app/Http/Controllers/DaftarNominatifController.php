<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Nominatif;
use Illuminate\Http\Request;
use App\Models\JenisPekerjaan;
use App\Models\NominatifUpahHarian;

class DaftarNominatifController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Tentukan Tanggal Mulai (Default: Senin minggu ini)
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))
            : Carbon::now()->startOfWeek();

        // 2. Generate 10 Hari Kerja (Skip Sabtu & Minggu)
        $dates = [];
        $tempDate = $startDate->copy();

        while (count($dates) < 10) {
            // Jika bukan Sabtu (6) dan bukan Minggu (0)
            if (!$tempDate->isWeekend()) {
                $dates[] = $tempDate->format('Y-m-d');
            }
            $tempDate->addDay();
        }

        // 3. Ambil Data Jenis Pekerjaan (Master)
        // Kita juga load relasi 'nominatifs' (orang-orangnya)
        // Dan untuk setiap orang, kita load 'upah_harians' di tanggal yang dipilih
        $jenisPekerjaans = JenisPekerjaan::with(['nominatifs.upah_harians' => function ($q) use ($dates) {
            $q->whereIn('tanggal', $dates);
        }])->orderBy('urutan')->get();

        // 4. Cek/Create Nominatif Dummy jika kosong (Agar tabel tidak kosong saat pertama kali)
        // Ini opsional, tapi membantu agar user langsung lihat baris inputan
        foreach ($jenisPekerjaans as $jenis) {
            if ($jenis->nominatifs->isEmpty()) {
                // Buat 1 baris kosong di database untuk jenis pekerjaan ini
                Nominatif::create([
                    'jenis_pekerjaan_id' => $jenis->id,
                    'tanggal_mulai' => $startDate->format('Y-m-d'),
                    'nama_personil' => '' // Nama kosong dulu
                ]);
                // Refresh data agar baris baru muncul
                $jenis->refresh();
            }
        }

        return view('nominatif.index', compact('jenisPekerjaans', 'dates', 'startDate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->input('nominatif'); // Array data personil
        $upahData = $request->input('upah');   // Array matrix upah

        // 1. Simpan Data Personil (Nama, Dana Kesehatan, dll)
        if ($data) {
            foreach ($data as $nominatifId => $values) {
                Nominatif::where('id', $nominatifId)->update([
                    'nama_personil'  => $values['nama'],
                    'dana_kesehatan' => $values['dana_kesehatan'] ?? 0,
                    'tk'             => $values['tk'] ?? 0,
                    'pj'             => $values['pj'] ?? 0,
                ]);
            }
        }

        // 2. Simpan Matrix Upah Harian
        if ($upahData) {
            foreach ($upahData as $nominatifId => $dates) {
                foreach ($dates as $date => $nominal) {

                    $nominal = $nominal ?? 0;

                    NominatifUpahHarian::updateOrCreate(
                        [
                            'nominatif_id' => $nominatifId,
                            'tanggal'      => $date
                        ],
                        [
                            'upah' => $nominal
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Data Nominatif berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
