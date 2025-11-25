<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Anggota Koperasi</title>
    <style>
        body {
            padding-left: 1cm;
            padding-right: 1cm;
            font-size: 12pt;
            font-family: Arial, Helvetica, sans-serif;
        }

        .text-center {
            text-align: center;
        }

        .label {
            width: 25%;
        }
    </style>
</head>

<body>
    <h4 class="text-center">Formulir Pendaftaran Anggota Koperasi PEGAWAI KEMEN PPPA</h4>
    <br>
    <p>Saya yang bertanda tangan dibawah ini :</p>
    <table style="width: 100%;">
        <tr>
            <td style="width: 30%; vertical-align: top">Nama</td>
            <td style="width: 5%; vertical-align: top">:</td>
            <td style="width: 75%; vertical-align: top">{{ ucwords(strtolower($nama)) }}</td>
        </tr>
        <tr>
            <td style="word-wrap: break-word;">Tempat/Tgl Lahir</td>
            <td style="vertical-align: top">:</td>
            <td style="vertical-align: top">{{ ucwords(strtolower($tempat_lahir)) . ', ' . \Carbon\Carbon::parse($tanggal_lahir)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td style="word-wrap: break-word;">Jenis Kelamin</td>
            <td style="vertical-align: top">:</td>
            <td style="vertical-align: top">{{$jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'}}</td>
        </tr>
        <tr>
            <td style="word-wrap: break-word;">NIK/NIP</td>
            <td style="vertical-align: top">:</td>
            <td style="vertical-align: top">{{ $nik }}/{{$nip}}</td>
        </tr>
        <tr>
            <td style="vartical-align: top; word-wrap: break-word;">Mulai Bekerja di Kemen PPPA</td>
            <td style="vertical-align: top">: </td>
            <td style="vertical-align: top">{{ \Carbon\Carbon::parse($mulai_bekerja)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; word-wrap: break-word;">Unit Kerja</td>
            <td style="vertical-align: top">: </td>
            <td style="vertical-align: top; text-align: justify;">{{ ucwords(strtolower($unit_kerja)) }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; word-wrap: break-word;">&nbsp;</td>
            <td style="vertical-align: top"></td>
            <td style="vertical-align: top; text-align: justify;"></td>
        </tr>
        <tr>
            <td style="vertical-align: top; word-wrap: break-word;">Simpanan Pokok</td>
            <td style="vertical-align: top">: </td>
            <td style="vertical-align: top; text-align: justify;">Rp. {{ number_format($simpanan_pokok, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; word-wrap: break-word;">Simpanan Wajib</td>
            <td style="vertical-align: top">: </td>
            <td style="vertical-align: top; text-align: justify;">Rp. {{ number_format($simpanan_wajib, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; word-wrap: break-word;">Simpanan Sukarela</td>
            <td style="vertical-align: top">: </td>
            <td style="vertical-align: top; text-align: justify;">Rp. {{ number_format($simpanan_sukarela, 0, ',', '.') }}</td>
        </tr>
    </table>
    <br>
    <p style="text-align: justify;">Bermaksud untuk menjadi anggota Koperasi <b>PEGAWAI KEMEN PPPA </b> dan sebagai
        anggota koperasi saya bersedia untuk menjalankan segala aturan yang tertuang dalam Anggaran Dasar, Anggaran
        Rumah Tangga Koperasi dan peraturan lain yang terkait.</p>
    <table style="width: 100%; margin-top: 2cm;">
        <tr>
            <td class="text-center">Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
            <td></td>
        </tr>
        <tr>
            <td class="text-center" style="width: 50%">Calon Anggota</td>
            <td class="text-center" style="width: 50%">Pengurus Koperasi</td>
        </tr>
        <tr>
            <td class="text-center">
                <img src="{{ $ttd }}" alt="TTE" height="100px" style="position: relative; display: block; margin: 0 auto;" type="image/png">
            </td>
            <td class="text-center"></td>
        </tr>
        <tr>
            <td class="text-center"><b>{{ ucwords(strtolower($nama)) }}</b></td>
            <td class="text-center">............................</td>
        </tr>
    </table>

</body>

</html>
