<!DOCTYPE html>
<html>

<head>
    <title>SPTJB</title>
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

        .italic {
            font-style: italic;
        }

        .underline {
            text-decoration: underline;
        }

        .header {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 40px;
            font-size: 14pt;
        }

        /* Tabel untuk meluruskan titik dua */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-data td {
            vertical-align: top;
            padding: 2px 0;
        }

        .col-label {
            width: 80px;
        }

        /* Lebar kolom label Nama/Jabatan */
        .col-sep {
            width: 20px;
            text-align: center;
        }

        .table-rincian {
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .table-rincian td {
            padding: 5px 0;
        }

        .col-num {
            width: 250px;
        }

        /* Lebar label rincian */

        .signature {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 300px;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <div class="header">SURAT PERNYATAAN TANGGUNG JAWAB</div>

    <div class="text-justify">
        Saya, yang bertandatangan dibawah ini:
    </div>

    <table class="table-data">
        <tr>
            <td class="col-label">Nama</td>
            <td class="col-sep">:</td>
            <td>{{ $data->nama_yang_bertandatangan }}</td>
        </tr>
        <tr>
            <td class="col-label">Jabatan</td>
            <td class="col-sep">:</td>
            <td>{{ $jabatan }}</td>
        </tr>
    </table>

    <div class="text-justify">
        menyatakan bertanggungjawab secara formal dan material atas penerimaan dan penggunaan dana yang dilaksanakan
        menggunakan dana APBN T.A 2025 melalui DIPA Badan Gizi Nasional TA 2025, dengan mata anggaran sebagai Bantuan
        Pemerintah Untuk Program Makan Bergizi Gratis. Sebagaimana Surat Pernyataan tanggunggungjawab penggunaan
        anggaran <span class="bold italic">Bahan Baku/Operasional/Insentif</span> beserta bukti-bukti pengeluaran yang
        sah dengan rincian :
    </div>

    <table class="table-rincian">
        <tr>
            <td class="col-num">1. Jumlah Penerimaan</td>
            <td class="col-sep">:</td>
            <td style="width: 30px;">Rp</td>
            <td style="text-align: right;">{{ number_format($data->jumlah_penerimaan, 0, ',', '.') }}</td>
            <td style="width: 50px;"></td>
        </tr>
        <tr>
            <td class="col-num">2. Jumlah Pengeluaran</td>
            <td class="col-sep">:</td>
            <td style="width: 30px;">Rp</td>
            <td style="text-align: right;">{{ number_format($data->jumlah_pengeluaran, 0, ',', '.') }}</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-num">3. Sisa Dana</td>
            <td class="col-sep">:</td>
            <td style="width: 30px;">Rp</td>
            <td style="text-align: right;">{{ number_format($data->sisa_dana, 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </table>

    <div class="text-justify">
        Demikian surat ini saya buat untuk dapat dipergunakan sebagaimana mestinya untuk dapat di pertanggungjawabkan.
    </div>

    <div class="signature">
        <div>{{ $data->kota_surat }}, {{ \Carbon\Carbon::parse($data->tanggal_surat)->translatedFormat('d F Y') }}</div>
        <div style="margin-bottom: 70px;">Mengetahui</div>

        <div class="underline">{{ $data->nama_yang_bertandatangan }}</div>
    </div>

    <div class="clear"></div>

</body>

</html>
