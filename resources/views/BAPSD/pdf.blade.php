<!DOCTYPE html>
<html>

<head>
    <title>BAPSD - {{ $data->nomor_surat }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
        }

        .text-center {
            text-align: center;
        }

        .text-justify {
            text-align: justify;
        }

        .bold {
            font-weight: bold;
        }

        .mt-4 {
            margin-top: 20px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        /* Kop Surat Placeholder */
        .kop-surat {
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Tanda Tangan Layout */
        .signature-table {
            width: 100%;
            margin-top: 50px;
        }

        .signature-table td {
            vertical-align: top;
            text-align: center;
            width: 33%;
        }

        .signature-space {
            height: 80px;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <h2 style="margin:0;">KOP SURAT SATKER</h2>
        <p style="margin:0;">Alamat Satuan Kerja, Telepon, Email</p>
    </div>

    <div class="text-center mb-4">
        <div class="bold" style="text-decoration: underline;">BERITA ACARA PENGALIHAN SISA DANA</div>
        <div>Nomor: {{ $data->nomor_surat }}</div>
    </div>

    <div class="text-justify mt-4">
        <p>
            Sehubungan dengan telah berakhirnya periode, sisa dana sebesar
            <span class="bold">Rp {{ number_format($data->sisa_dana, 0, ',', '.') }},-</span>
            akan dialihkan ke periode selanjutnya yang dimulai pada tanggal
            <span class="bold">{{ $data->periode_lanjut->translatedFormat('d F Y') }}</span>.
        </p>

        <p>
            Pengalihan sisa dana ini bertujuan untuk mendukung kegiatan yang direncanakan pada periode berikutnya.
            Adapun periode sebelumnya telah berakhir pada tanggal
            <span class="bold">{{ $data->periode_berakhir->translatedFormat('d F Y') }}</span>.
        </p>
    </div>

    <table class="signature-table">
        <tr>
            <td>
                <div>Pihak Pertama,</div>
                <div>Yayasan</div>
                <div class="signature-space"></div>
                <div class="bold" style="text-decoration: underline;">{{ $data->nama_yayasan }}</div>
                <div>Ketua/Mewakili</div>
            </td>

            <td>
                <div>Mengetahui,</div>
                <div>Kepala SPPG</div>
                <div class="signature-space"></div>
                <div class="bold" style="text-decoration: underline;">{{ $data->nama_kepala_sppg }}</div>
            </td>

            <td>
                <div>Pihak Kedua,</div>
                <div>&nbsp;</div>
                <div class="signature-space"></div>
                <div class="bold" style="text-decoration: underline;">{{ $data->nama_staf_akun }}</div>
                <div>Staf Akuntansi SPPG</div>
            </td>
        </tr>
    </table>

</body>

</html>
