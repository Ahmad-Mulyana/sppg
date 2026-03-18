<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kebutuhan;
use App\Models\PorsiHarian;
use Illuminate\Http\Request;

class RekapPorsiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Tentukan Tanggal Awal (Senin Minggu Ini atau Filter User)
        // Jika ada input 'start_date' dari user, pakai itu. Jika tidak, pakai Senin minggu ini.
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfWeek()
            : Carbon::now()->startOfWeek();

        // 2. Generate 5 Hari (Senin - Jumat)
        $dates = [];
        for ($i = 0; $i < 5; $i++) {
            $dates[] = $startDate->copy()->addDays($i)->format('Y-m-d');
        }

        // 3. Ambil Master Kebutuhan + Data Porsi di tanggal-tanggal tersebut
        // Kita pakai Eager Loading (with) supaya query-nya cepat & hemat memori
        $kebutuhans = Kebutuhan::with(['porsi_harians' => function ($query) use ($dates) {
            $query->whereIn('tanggal', $dates);
        }])->get();

        return view('rekap.index', compact('kebutuhans', 'dates', 'startDate'));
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
        // Validasi input harus berupa array
        $request->validate([
            'porsi' => 'required|array',
        ]);

        // Input dari form bentuknya: porsi[kebutuhan_id][tanggal] = jumlah
        $matrixData = $request->input('porsi');

        foreach ($matrixData as $kebutuhanId => $dates) {
            foreach ($dates as $date => $jumlah) {

                // Pastikan jumlah tidak null, kalau kosong anggap 0
                $jumlah = $jumlah ?? 0;

                // Fitur Ajaib Laravel: updateOrCreate
                // "Cari data berdasarkan ID & Tanggal. Kalau ada, UPDATE jumlahnya. Kalau belum ada, CREATE baru."
                PorsiHarian::updateOrCreate(
                    [
                        'kebutuhan_id' => $kebutuhanId,
                        'tanggal'      => $date
                    ],
                    [
                        'jumlah_porsi' => $jumlah
                    ]
                );
            }
        }
        return redirect()->back()->with('success', 'Data berhasil disimpan!');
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
