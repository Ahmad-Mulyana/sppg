<x-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased mt-16 sm:mt-20">
        <div class="mx-auto max-w-7xl px-4 lg:px-12">

            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden mb-6 p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Laporan Penggunaan Anggaran</h2>

                <form action="{{ route('lpa.store') }}" method="POST">
                    @csrf

                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2 border-b pb-1">I. Data Umum
                    </h3>
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-2 text-sm font-medium">Nomor Surat</label>
                            <input type="text" name="nomor_surat"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="01/LPA/V/2025" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Tanggal Mulai (Periode)</label>
                            <input type="date" name="tanggal_mulai"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Nama Penanggung Jawab</label>
                            <input type="text" name="nama_penanggung_jawab"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="Rakha Pratama / Niki" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Yayasan / SPPG</label>
                            <input type="text" name="nama_yayasan_sppg"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="Persera / Khusus Kota Depok..." required>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2 border-b pb-1 mt-6">II.
                        Rincian Keuangan (Rp)</h3>
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-2 text-sm font-medium">Bahan Baku (Diajukan)</label>
                            <input type="number" name="bahan_baku_ajuan"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Bahan Baku (Terealisasi)</label>
                            <input type="number" name="bahan_baku_realisasi"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium">Operasional (Diajukan)</label>
                            <input type="number" name="operasional_ajuan"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Operasional (Terealisasi)</label>
                            <input type="number" name="operasional_realisasi"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium">Sewa (Diajukan)</label>
                            <input type="number" name="sewa_ajuan"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Sewa (Terealisasi)</label>
                            <input type="number" name="sewa_realisasi"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="0" required>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2 border-b pb-1 mt-6">III.
                        Footer & Tanda Tangan</h3>
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-2 text-sm font-medium">No. Rekening / Virtual Akun</label>
                            <input type="text" name="no_rekening"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="92019..." required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Kota</label>
                            <input type="text" name="kota"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5"
                                placeholder="Depok" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium">Tanggal Tanda Tangan</label>
                            <input type="date" name="tanggal_ttd"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium">Nama Pihak Pertama (Ketua Yayasan)</label>
                            <input type="text" name="nama_pihak_pertama"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">Nama Pihak Kedua (Staf Akuntansi)</label>
                            <input type="text" name="nama_pihak_kedua"
                                class="bg-gray-50 border border-gray-300 text-sm rounded-lg w-full p-2.5" required>
                        </div>
                    </div>

                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Simpan
                        Laporan</button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Nomor Surat</th>
                            <th class="px-4 py-3">Penanggung Jawab</th>
                            <th class="px-4 py-3">Periode Mulai</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="border-b">
                                <td class="px-4 py-3">{{ $item->nomor_surat }}</td>
                                <td class="px-4 py-3">{{ $item->nama_penanggung_jawab }}</td>
                                <td class="px-4 py-3">{{ $item->tanggal_mulai->format('d M Y') }}</td>
                                <td class="px-4 py-3 flex justify-end space-x-2">
                                    <a href="{{ route('lpa.export', $item->id) }}" target="_blank"
                                        class="text-white bg-red-600 hover:bg-red-700 rounded-lg text-xs px-3 py-2">PDF</a>
                                    <form action="{{ route('lpa.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus?');">
                                        @csrf @method('DELETE')
                                        <button
                                            class="text-red-600 hover:text-red-900 text-xs px-3 py-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</x-layout>
