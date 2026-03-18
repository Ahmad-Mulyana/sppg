<x-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased mt-16 sm:mt-20">
        <div class="mx-auto max-w-7xl px-4 lg:px-12">

            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden mb-6 p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Buat Surat Pernyataan Tanggung Jawab
                </h2>
                <form action="{{ route('sptjb.store') }}" method="POST">
                    @csrf
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Yang
                                Bertandatangan</label>
                            <input type="text" name="nama_yang_bertandatangan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="Contoh: Rakha Pratama, S.Pd..." required>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jabatan
                                (Statis)</label>
                            <input type="text" disabled value="Kepala Satuan Pelayanan Pemenuhan Gizi/Ketua Yayasan"
                                class="bg-gray-200 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah
                                Penerimaan (Rp)</label>
                            <input type="number" name="jumlah_penerimaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="89991000" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah
                                Pengeluaran (Rp)</label>
                            <input type="number" name="jumlah_pengeluaran"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="84259500" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kota
                                Surat</label>
                            <input type="text" name="kota_surat"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="Depok" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal
                                Surat</label>
                            <input type="date" name="tanggal_surat"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                required>
                        </div>

                    </div>
                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Simpan
                        SPTJB</button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Penerimaan</th>
                            <th class="px-4 py-3">Pengeluaran</th>
                            <th class="px-4 py-3">Sisa Dana</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3">{{ $item->nama_yang_bertandatangan }}</td>
                                <td class="px-4 py-3 text-green-600">Rp
                                    {{ number_format($item->jumlah_penerimaan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-red-600">Rp
                                    {{ number_format($item->jumlah_pengeluaran, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-bold">Rp {{ number_format($item->sisa_dana, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 flex justify-end space-x-2">
                                    <a href="{{ route('sptjb.export', $item->id) }}" target="_blank"
                                        class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-2">PDF</a>
                                    <form action="{{ route('sptjb.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus?');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 font-medium text-xs px-3 py-2">Hapus</button>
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
