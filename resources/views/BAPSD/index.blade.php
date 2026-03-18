<x-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased mt-16 sm:mt-20">
        <div class="mx-auto max-w-7xl px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden mb-6 p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Buat Berita Acara Pengalihan Sisa Dana
                </h2>

                <form action="{{ route('bapsd.store') }}" method="POST">
                    @csrf
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor
                                Surat</label>
                            <div class="flex">
                                <span
                                    class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-r-0 border-gray-300 rounded-l-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                    No:
                                </span>
                                <input type="text" name="nomor_surat"
                                    class="rounded-none rounded-r-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5"
                                    placeholder=".../BAPSD/IX/2026" required>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Awal
                                Nominatif</label>
                            <input type="date" name="tanggal_referensi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                required>
                            <p class="mt-1 text-xs text-gray-500">Sistem akan otomatis menghitung tanggal berakhir (Hari
                                ke-10) dan tanggal mulai selanjutnya.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Sisa Dana
                                (Rp)</label>
                            <input type="number" name="sisa_dana"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="163500000" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Yayasan
                                (Pihak 1)</label>
                            <input type="text" name="nama_yayasan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="Ketua Yayasan..." required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Staf Akun
                                (Pihak 2)</label>
                            <input type="text" name="nama_staf_akun"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="Staf Akuntansi..." required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Kepala SPPG
                                (Mengetahui)</label>
                            <input type="text" name="nama_kepala_sppg"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                placeholder="Kepala SPPG..." required>
                        </div>
                    </div>
                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan
                        & Generate</button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Nomor Surat</th>
                            <th class="px-4 py-3">Periode Berakhir</th>
                            <th class="px-4 py-3">Periode Lanjut</th>
                            <th class="px-4 py-3">Sisa Dana</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3">{{ $item->nomor_surat }}</td>
                                <td class="px-4 py-3">{{ $item->periode_berakhir->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $item->periode_lanjut->format('d M Y') }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($item->sisa_dana, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 flex items-center justify-end space-x-2">
                                    <a href="{{ route('bapsd.export', $item->id) }}" target="_blank"
                                        class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-2">
                                        PDF
                                    </a>
                                    <form action="{{ route('bapsd.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus data ini?');">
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
