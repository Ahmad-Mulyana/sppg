<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penggunaan Anggaran</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.3;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 5px;
        }

        .sub-header {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 20px;
        }

        /* Tabel Data Identitas */
        .table-info {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .table-info td {
            vertical-align: top;
            padding: 2px 0;
        }

        .label-col {
            width: 130px;
        }

        .sep-col {
            width: 10px;
        }

        /* Tabel Keuangan (Bordernya hanya garis horizontal tipis atau custom) */
        .table-finance {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .table-finance th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px;
        }

        .table-finance td {
            padding: 5px;
        }

        .rupiah {
            width: 20px;
        }

        .angka {
            text-align: right;
        }

        /* Baris Total */
        .total-row td {
            border-top: 1px solid #000;
            font-weight: bold;
        }

        /* Keterangan */
        .desc-box {
            margin-bottom: 20px;
        }

        .table-desc td {
            vertical-align: top;
            padding: 2px 0;
        }

        /* Footer TTD */
        .signature-table {
            width: 100%;
            margin-top: 30px;
            text-align: center;
        }

        .signature-table td {
            vertical-align: top;
            width: 33%;
        }

        .sign-space {
            height: 70px;
        }
    </style>
</head>

<body>

    <div class="header">LAPORAN PENGGUNAAN ANGGARAN</div>
    <div class="sub-header">Nomor : {{ $data->nomor_surat }}</div>

    <div style="margin-bottom: 15px;">
        Periode {{ $data->tanggal_mulai->translatedFormat('d F Y') }} - {{ $endDate->translatedFormat('d F Y') }}
    </div>

    <div>Yang bertanda tangan di bawah ini :</div>

    <table class="table-info">
        <tr>
            <td class="label-col">Nama</td>
            <td class="sep-col">:</td>
            <td>{{ $data->nama_penanggung_jawab }}</td>
        </tr>
        <tr>
            <td class="label-col">Jabatan</td>
            <td class="sep-col">:</td>
            <td>Kepala Satuan Pelayanan Pemenuhan Gizi / Ketua Yayasan</td>
        </tr>
        <tr>
            <td class="label-col">Yayasan/SPPG</td>
            <td class="sep-col">:</td>
            <td>{{ $data->nama_yayasan_sppg }}</td>
        </tr>
    </table>

    <div>Dengan ini menyampaikan laporan penggunaan dana sebagai berikut:</div>

    <div class="bold" style="margin-top: 15px;">I. RINCIAN KEUANGAN</div>

    <table class="table-finance">
        <thead>
            <tr>
                <th></th>
                <th colspan="2">Dana Diajukan (Rp)</th>
                <th colspan="2">Dana Terealisasi (Rp)</th>
                <th colspan="2">Sisa Dana (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Bahan Baku</td>
                <td class="rupiah">: Rp</td>
                <td class="angka">{{ number_format($data->bahan_baku_ajuan, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($data->bahan_baku_realisasi, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($sisaBahan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Operasional</td>
                <td class="rupiah">: Rp</td>
                <td class="angka">{{ number_format($data->operasional_ajuan, 0, ',', '.') }}</td>
                <td class="rupiah" style="color:red;">Rp</td>
                <td class="angka" style="color:red;">{{ number_format($data->operasional_realisasi, 0, ',', '.') }}
                </td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($sisaOps, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Sewa</td>
                <td class="rupiah">: Rp</td>
                <td class="angka">{{ number_format($data->sewa_ajuan, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($data->sewa_realisasi, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ $sisaSewa == 0 ? '-' : number_format($sisaSewa, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td>Total</td>
                <td class="rupiah">: Rp</td>
                <td class="angka">{{ number_format($totalAjuan, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($totalRealisasi, 0, ',', '.') }}</td>
                <td class="rupiah">Rp</td>
                <td class="angka">{{ number_format($totalSisa, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="bold">II. KETERANGAN</div>
    <div class="desc-box">
        Dana yang telah digunakan sesuai dengan kebutuhan kegiatan yang telah direncanakan, dengan rincian sebagai
        berikut:
        <table class="table-info" style="margin-top: 5px;">
            <tr>
                <td class="label-col">Bahan Baku</td>
                <td class="sep-col">:</td>
                <td>Pengadaan bahan baku utama untuk pelaksanaan kegiatan.</td>
            </tr>
            <tr>
                <td class="label-col">Operasional</td>
                <td class="sep-col">:</td>
                <td>Biaya untuk transportasi, ATK, konsumsi, dan keperluan teknis lainnya.</td>
            </tr>
            <tr>
                <td class="label-col">Sewa</td>
                <td class="sep-col">:</td>
                <td>Bangunan, Mobil, dll</td>
            </tr>
            <tr>
                <td class="label-col">No. Rekening</td>
                <td class="sep-col">:</td>
                <td>{{ $data->no_rekening }}</td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        Sisa dana sebesar Rp. {{ number_format($totalSisa, 0, ',', '.') }} akan dialihkan ke Periode selanjutnya.<br>
        Pengalihan Sisa dana ini bertujuan untuk mendukung kegiatan yang telah direncanakan pada Periode selanjutnya.
    </div>

    <table class="signature-table">
        <tr>
            <td>
                <div>Pihak Pertama</div>
                <div>Yayasan Perjuangan Untuk Kesejahteraan Rakyat</div>
                <div class="sign-space"></div>
                <div style="border-top:1px dotted black; width: 80%; margin: 0 auto;"></div>
                <div>{{ $data->nama_pihak_pertama }}</div>
                <div>Ketua/Mewakili</div>
            </td>

            <td></td>

            <td>
                <div>{{ $data->kota }}, {{ $data->tanggal_ttd->translatedFormat('d F Y') }}</div>
                <div>Pihak Kedua</div>
                <div>Staf Akuntansi SPPG {{ $data->kota }}</div>
                <div class="sign-space"></div>
                <div>{{ $data->nama_pihak_kedua }}</div>
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 20px;">
        <div>Mengetahui,</div>
        <div>Kepala SPPG {{ $data->kota }}</div>
        <div class="sign-space"></div>
        <div>{{ $data->nama_penanggung_jawab }}</div>
    </div>

</body>

</html>
