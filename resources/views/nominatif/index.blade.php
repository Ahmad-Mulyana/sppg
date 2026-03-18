<x-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased mt-16 sm:mt-20">
        <div class="mx-auto max-w-full px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">

                <div
                    class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4 border-b dark:border-gray-700">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Nominatif Pembayaran</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Periode 10 Hari Kerja (Senin - Jumat)</p>
                    </div>

                    <div class="flex items-center space-x-3">
                        <form action="{{ route('nominatif.index') }}" method="GET" class="flex items-center space-x-2">
                            <label for="start_date"
                                class="text-sm font-medium text-gray-900 dark:text-white whitespace-nowrap">Mulai
                                Tgl:</label>
                            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                                onchange="this.form.submit()"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        </form>

                        <button type="button" data-modal-target="exportNominatifModal"
                            data-modal-toggle="exportNominatifModal"
                            class="flex items-center justify-center text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-green-600 dark:hover:bg-green-700 focus:outline-none dark:focus:ring-green-800">
                            <svg class="h-3.5 w-3.5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>

                <form action="{{ route('nominatif.store') }}" method="POST">
                    @csrf

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400 text-center whitespace-nowrap">
                                <tr>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 w-10">No</th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 min-w-[200px]">
                                        Jenis Pekerjaan</th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 min-w-[200px]">Nama
                                    </th>

                                    @foreach ($dates as $date)
                                        <th
                                            class="px-2 py-1 border border-gray-300 dark:border-gray-600 bg-blue-50 dark:bg-gray-800 min-w-[100px]">
                                            {{ \Carbon\Carbon::parse($date)->translatedFormat('d M') }}
                                        </th>
                                    @endforeach

                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 bg-green-50 dark:bg-gray-800 min-w-[120px]">
                                        Honorarium<br>Sukarelawan</th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 min-w-[120px]">
                                        Dana<br>Kesehatan</th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 min-w-[100px]">TK
                                    </th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 min-w-[100px]">PJ
                                    </th>
                                    <th rowspan="2"
                                        class="px-4 py-3 border border-gray-300 dark:border-gray-600 bg-yellow-50 dark:bg-gray-800 min-w-[120px]">
                                        Total<br>Upah</th>
                                </tr>
                                <tr>
                                    @foreach ($dates as $date)
                                        <th class="px-1 py-1 border border-gray-300 dark:border-gray-600 text-[10px]">
                                            Upah Harian</th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($jenisPekerjaans as $jenis)
                                    @foreach ($jenis->nominatifs as $nominatif)
                                        <tr
                                            class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">

                                            <td class="px-4 py-3 text-center border-r dark:border-gray-600">
                                                {{ $no++ }}</td>

                                            <td
                                                class="px-4 py-3 font-medium text-gray-900 dark:text-white border-r dark:border-gray-600 whitespace-nowrap">
                                                {{ $jenis->nama_pekerjaan }}
                                            </td>

                                            <td class="p-1 border-r dark:border-gray-600">
                                                <input type="text" name="nominatif[{{ $nominatif->id }}][nama]"
                                                    value="{{ $nominatif->nama_personil }}" placeholder="Nama..."
                                                    class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                            </td>

                                            @php $totalHonorarium = 0; @endphp

                                            @foreach ($dates as $date)
                                                @php
                                                    $dataUpah = $nominatif->upah_harians
                                                        ->where('tanggal', $date)
                                                        ->first();
                                                    $nominal = $dataUpah ? $dataUpah->upah : 0;
                                                    $totalHonorarium += $nominal;
                                                @endphp
                                                <td class="p-1 border-r dark:border-gray-600">
                                                    <input type="number"
                                                        name="upah[{{ $nominatif->id }}][{{ $date }}]"
                                                        value="{{ $nominal == 0 ? '' : $nominal }}" placeholder="0"
                                                        class="w-full text-right bg-white border border-gray-300 text-gray-900 text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                </td>
                                            @endforeach

                                            <td
                                                class="px-4 py-3 font-bold text-right border-r dark:border-gray-600 bg-green-50 dark:bg-gray-800 text-green-700">
                                                {{ number_format($totalHonorarium, 0, ',', '.') }}
                                            </td>

                                            <td class="p-1 border-r dark:border-gray-600">
                                                <input type="number"
                                                    name="nominatif[{{ $nominatif->id }}][dana_kesehatan]"
                                                    value="{{ $nominatif->dana_kesehatan == 0 ? '68000' : $nominatif->dana_kesehatan }}"
                                                    class="w-full text-right bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                            </td>

                                            <td class="p-1 border-r dark:border-gray-600">
                                                <input type="number" name="nominatif[{{ $nominatif->id }}][tk]"
                                                    value="{{ $nominatif->tk == 0 ? '' : $nominatif->tk }}"
                                                    placeholder="0"
                                                    class="w-full text-right bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                            </td>

                                            <td class="p-1 border-r dark:border-gray-600">
                                                <input type="number" name="nominatif[{{ $nominatif->id }}][pj]"
                                                    value="{{ $nominatif->pj == 0 ? '' : $nominatif->pj }}"
                                                    placeholder="0"
                                                    class="w-full text-right bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                            </td>

                                            @php
                                                // Jika dana_kesehatan di DB masih 0, anggap 68.000 utk tampilan awal (kecuali diubah user nanti)
                                                // Tapi agar akurat dengan apa yang tersimpan, kita pakai value dari DB saja.
                                                // Kalau mau auto 68rb di kalkulasi walau DB 0, bisa pakai ternary operator.
                                                $danaKes =
                                                    $nominatif->dana_kesehatan == 0
                                                        ? 68000
                                                        : $nominatif->dana_kesehatan;
                                                $grandTotal =
                                                    $totalHonorarium + $danaKes + $nominatif->tk + $nominatif->pj;
                                            @endphp
                                            <td
                                                class="px-4 py-3 font-bold text-right border-r dark:border-gray-600 bg-yellow-50 dark:bg-gray-800 text-blue-700">
                                                {{ number_format($grandTotal, 0, ',', '.') }}
                                            </td>

                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div
                        class="p-4 border-t dark:border-gray-700 flex justify-end bg-gray-50 dark:bg-gray-800 sticky bottom-0">
                        <button type="submit"
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </section>

    <div id="exportNominatifModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Export Daftar Nominatif
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="exportNominatifModal">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <form action="#" method="GET">
                    <div class="grid gap-4 mb-4">
                        <div>
                            <label for="export_start_date"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Mulai
                                Periode</label>
                            <input type="date" name="export_start_date" id="export_start_date"
                                value="{{ $startDate->format('Y-m-d') }}"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                required>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Sistem akan meng-export data <b>10 hari kerja</b> terhitung dari tanggal yang dipilih.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button type="submit"
                            class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                            Download Excel
                        </button>
                        <button data-modal-toggle="exportNominatifModal" type="button"
                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
