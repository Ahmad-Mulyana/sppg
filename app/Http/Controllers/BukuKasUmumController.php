<?php

namespace App\Http\Controllers;

use App\Models\BukuKasUmum;
use Illuminate\Http\Request;

class BukuKasUmumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = BukuKasUmum::latest()->paginate(10);

        return view('bukuKasUmum', compact('items'));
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
        $validatedData = $request->validate([
            'bulan'            => 'required|string',
            'tanggal'          => 'required|date',
            'no_bukti'         => 'required|string',
            'uraian_transaksi' => 'required|string',
            'debet'            => 'nullable|numeric',
            'kredit'           => 'nullable|numeric',
            'saldo'            => 'required|numeric',
        ]);

        $validatedData['debet'] = $validatedData['debet'] ?? 0;
        $validatedData['kredit'] = $validatedData['kredit'] ?? 0;

        BukuKasUmum::create($validatedData);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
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
        $item = BukuKasUmum::findOrFail($id);

        $validatedData = $request->validate([
            'bulan'            => 'required|string',
            'tanggal'          => 'required|date',
            'no_bukti'         => 'required|string',
            'uraian_transaksi' => 'required|string',
            'debet'            => 'nullable|numeric',
            'kredit'           => 'nullable|numeric',
            'saldo'            => 'required|numeric',
        ]);

        $validatedData['debet'] = $validatedData['debet'] ?? 0;
        $validatedData['kredit'] = $validatedData['kredit'] ?? 0;

        $item->update($validatedData);

        return redirect()->route('bukuKasUmum')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = BukuKasUmum::findOrFail($id);

        $item->delete();

        return redirect()->route('bukuKasUmum')->with('success', 'Data berhasil dihapus!');
    }
}
