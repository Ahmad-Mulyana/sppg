<?php

namespace App\Http\Controllers;

use App\Models\Sptjb;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SptjbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Sptjb::latest()->paginate(10);
        return view('SPTJB.index', compact('items'));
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
        $val = $request->validate([
            'nama_yang_bertandatangan' => 'required|string',
            'jumlah_penerimaan'        => 'required|numeric',
            'jumlah_pengeluaran'       => 'required|numeric',
            'kota_surat'               => 'required|string',
            'tanggal_surat'            => 'required|date',
        ]);

        // LOGIC: Hitung Sisa Dana Otomatis
        $sisaDana = $val['jumlah_penerimaan'] - $val['jumlah_pengeluaran'];

        Sptjb::create([
            'nama_yang_bertandatangan' => $val['nama_yang_bertandatangan'],
            'jumlah_penerimaan'        => $val['jumlah_penerimaan'],
            'jumlah_pengeluaran'       => $val['jumlah_pengeluaran'],
            'sisa_dana'                => $sisaDana, // Simpan hasil hitungan
            'kota_surat'               => $val['kota_surat'],
            'tanggal_surat'            => $val['tanggal_surat'],
        ]);

        return redirect()->back()->with('success', 'SPTJB berhasil dibuat!');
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
        Sptjb::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data dihapus');
    }

    public function export($id)
    {
        $data = Sptjb::findOrFail($id);

        // Kita set Jabatan Statis di sini atau langsung di View
        $jabatan = "Kepala Satuan Pelayanan Pemenuhan Gizi/Ketua Yayasan";

        $pdf = Pdf::loadView('sptjb.pdf', compact('data', 'jabatan'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('SPTJB_' . $data->id . '.pdf');
    }
}
