<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Bapsd;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BapsdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Tampilkan list berita acara yang pernah dibuat
        $items = Bapsd::latest()->paginate(10);
        return view('BAPSD.index', compact('items'));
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
        // 1. Validasi Input
        $val = $request->validate([
            'nomor_surat'       => 'required|string',
            'sisa_dana'         => 'required|numeric',
            'tanggal_referensi' => 'required|date', // Tanggal Mulai Nominatif (29 Dec)
            'nama_yayasan'      => 'required|string',
            'nama_kepala_sppg'  => 'required|string',
            'nama_staf_akun'    => 'required|string',
        ]);

        // 2. LOGIKA HITUNG TANGGAL (Core Logic)
        $startDate = Carbon::parse($request->tanggal_referensi);

        // A. Hitung "Periode Berakhir" (Hari Kerja ke-10)
        // Mulai dari hari ke-1, loop sampai count = 10
        $count = 1;
        $tempDate = $startDate->copy();
        while ($count < 10) {
            $tempDate->addDay();
            if (!$tempDate->isWeekend()) { // Skip Sabtu Minggu
                $count++;
            }
        }
        $periodeBerakhir = $tempDate->copy(); // Contoh: 09 Jan

        // B. Hitung "Periode Selanjutnya" (Hari Kerja Berikutnya setelah berakhir)
        $nextDate = $periodeBerakhir->copy()->addDay();
        while ($nextDate->isWeekend()) {
            $nextDate->addDay();
        }
        $periodeLanjut = $nextDate->copy(); // Contoh: 12 Jan

        // 3. Simpan ke Database
        Bapsd::create([
            'nomor_surat'       => $val['nomor_surat'],
            'sisa_dana'         => $val['sisa_dana'],
            'tanggal_referensi' => $val['tanggal_referensi'],
            'periode_berakhir'  => $periodeBerakhir,
            'periode_lanjut'    => $periodeLanjut,
            'nama_yayasan'      => $val['nama_yayasan'],
            'nama_kepala_sppg'  => $val['nama_kepala_sppg'],
            'nama_staf_akun'    => $val['nama_staf_akun'],
        ]);

        return redirect()->back()->with('success', 'Berita Acara berhasil dibuat!');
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
        Bapsd::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data dihapus');
    }

    public function export($id)
    {
        $data = Bapsd::findOrFail($id);

        $pdf = Pdf::loadView('bapsd.pdf', compact('data'))
            ->setPaper('a4', 'portrait');

        $safeNomorSurat = str_replace(['/', '\\'], '-', $data->nomor_surat);

        return $pdf->stream('BAPSD_' . $safeNomorSurat . '.pdf');
    }
}
