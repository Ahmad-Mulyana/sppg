<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\LaporanPenggunaan;

class LaporanPenggunaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = LaporanPenggunaan::latest()->paginate(10);
        return view('LPA.index', compact('items'));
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
        // Validasi simpel (bisa diperketat jika perlu)
        $val = $request->validate([
            'nomor_surat' => 'required',
            'tanggal_mulai' => 'required|date',
            'nama_penanggung_jawab' => 'required',
            'nama_yayasan_sppg' => 'required',
            'bahan_baku_ajuan' => 'required|numeric',
            'bahan_baku_realisasi' => 'required|numeric',
            'operasional_ajuan' => 'required|numeric',
            'operasional_realisasi' => 'required|numeric',
            'sewa_ajuan' => 'required|numeric',
            'sewa_realisasi' => 'required|numeric',
            'no_rekening' => 'required',
            'kota' => 'required',
            'tanggal_ttd' => 'required|date',
            'nama_pihak_pertama' => 'required',
            'nama_pihak_kedua' => 'required',
        ]);

        LaporanPenggunaan::create($val);

        return redirect()->back()->with('success', 'Laporan berhasil disimpan!');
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
        LaporanPenggunaan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data dihapus');
    }

    public function export($id)
    {
        $data = LaporanPenggunaan::findOrFail($id);

        // 1. Logic Hitung Periode 10 Hari Kerja
        $startDate = $data->tanggal_mulai;
        $tempDate = $startDate->copy();
        $count = 1;
        while ($count < 10) {
            $tempDate->addDay();
            if (!$tempDate->isWeekend()) {
                $count++;
            }
        }
        $endDate = $tempDate;

        // 2. Logic Hitung Total & Sisa
        // Bahan Baku
        $sisaBahan = $data->bahan_baku_ajuan - $data->bahan_baku_realisasi;
        // Operasional
        $sisaOps   = $data->operasional_ajuan - $data->operasional_realisasi;
        // Sewa
        $sisaSewa  = $data->sewa_ajuan - $data->sewa_realisasi;

        // Grand Totals
        $totalAjuan     = $data->bahan_baku_ajuan + $data->operasional_ajuan + $data->sewa_ajuan;
        $totalRealisasi = $data->bahan_baku_realisasi + $data->operasional_realisasi + $data->sewa_realisasi;
        $totalSisa      = $sisaBahan + $sisaOps + $sisaSewa;

        // Kirim semua variabel ke PDF
        $pdf = Pdf::loadView('lpa.pdf', compact(
            'data',
            'endDate',
            'sisaBahan',
            'sisaOps',
            'sisaSewa',
            'totalAjuan',
            'totalRealisasi',
            'totalSisa'
        ))->setPaper('a4', 'portrait');

        // Ganti slash jadi strip biar aman download
        $safeNomor = str_replace(['/', '\\'], '-', $data->nomor_surat);

        return $pdf->stream('Laporan_' . $safeNomor . '.pdf');
    }
}
