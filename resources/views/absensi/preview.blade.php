<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Formulir Pendaftaran Calon Anggota Koperasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }
        .container {
            margin: 0.8cm;
            margin-top: 0px;
            margin-bottom: 0px;
        }
        .section-title {
            font-weight: bold;
            margin-bottom: 5px
        }
        .text-center {
            text-align: center;
        }
        table {
            width: 100%;
            margin-left: 10px;
        }
        table td {
            padding: 2px;
            vertical-align: top;

        }
        ul {
            padding: 0px;
            margin:0px;
            margin-left: 35px;
        }
        ul li {
            padding-left: 10px;
            padding-top: 3px;
            padding-bottom: 3px;
        }
        .desc {
            text-align: justify;
            line-height: 1.5;
            margin-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center"><b>FORMULIR PENDAFTARAN <br> CALON ANGGOTA KOPERASI PEGAWAI KEMEN PPPA</b></div>
        <br>
        <div class="section-title">I. Identitas Pribadi</div>
        <table>
            <tr>
                <td style="width: 5.5cm;">1. Nama Lengkap</td>
                <td>:</td>
                <td colspan="3">{{$nama}}</td>
            </tr>
            <tr>
                <td>2. NIK</td>
                <td>:</td>
                <td colspan="3">{{$nik}}</td>
            </tr>
            <tr>
                <td>3. Tempat/Tanggal Lahir</td>
                <td>:</td>
                <td colspan="3">{{ ucwords(strtolower($tempat_lahir)) . ', ' . \Carbon\Carbon::parse($tanggal_lahir)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>4. Jenis Kelamin</td>
                <td>:</td>
                <td >
                    <img src="{{$icon_jk_laki_laki}}" style="width: 14px"> Laki-laki
                </td>
                <td>
                    <img src="{{$icon_jk_perempuan}}" style="width: 14px"> Perempuan
                </td>
            </tr>
            <tr>
                <td>5. Status Perkawinan</td>
                <td>:</td>
                <td><img src="{{$icon_belum_kawin}}" style="width: 14px"> Belum Kawin</td>
                <td><img src="{{$icon_kawin}}" style="width: 14px"> Kawin</td>
                <td><img src="{{$icon_cerai}}" style="width: 14px"> Cerai</td>
            </tr>
            <tr>
                <td>6. Alamat Tempat Tinggal</td>
                <td>:</td>
                <td colspan="3">{{$alamat}}</td>
            </tr>
            <tr>
                <td>7. No. HP/WhatsApp</td>
                <td>:</td>
                <td colspan="3">{{$handphone}}</td>
            </tr>
            <tr>
                <td>8. Email</td>
                <td>:</td>
                <td colspan="3">{{$email}}</td>
            </tr>
        </table><br>

        <div class="section-title">II. Identitas Pekerjaan</div>
        <table>
            <tr>
                <td style="width: 5.5cm;">1. Pekerjaan / Jabatan</td>
                <td>:</td>
                <td>{{$jabatan}}</td>
            </tr>
            <tr>
                <td>2. NIP</td>
                <td>:</td>
                <td>{{$nip}}</td>
            </tr>
            <tr>
                <td>3. Instansi / Tempat Kerja</td>
                <td>:</td>
                <td>{{$instansi_asal}}</td>
            </tr>
            <tr>
                <td>4. Alamat Kantor</td>
                <td>:</td>
                <td>{{$alamat_kantor}}</td>
            </tr>
            <tr>
                <td>5. No. Telepon Kantor</td>
                <td>:</td>
                <td>{{$no_telepon_kantor}}</td>
            </tr>
        </table><br>

        <div class="section-title" style="margin-bottom: 5px">III. Komitmen Keanggotaan</div>
        <span style="margin-left: 20px;">Saya menyatakan bersedia untuk:</span>
        <ul>
            <li>Menjadi anggota Koperasi Pegawai Kemen PPPA</li>
            <li>Mematuhi Anggaran Dasar dan Anggaran Rumah Tangga (AD/ART) koperasi</li>
            <li>Aktif dalam kegiatan koperasi</li>
            <li>Simpanan Pokok : Rp. {{ number_format($simpanan_pokok, 0, ',', '.') }}</li>
            <li>Simpanan Wajib : Rp. {{ number_format($simpanan_wajib, 0, ',', '.') }}</li>
            <li>Simpanan Sukarela : Rp. {{ number_format($simpanan_sukarela, 0, ',', '.') }}</li>
        </ul>
        <br>
        <div class="section-title">IV. Pernyataan</div>
        <div class="desc">Saya menyatakan bahwa data yang saya isi dalam formulir ini adalah benar. Apabila di kemudian hari terdapat ketidaksesuaian, saya bersedia untuk bertanggung jawab sepenuhnya.</div>
        <br>
        <div class="text-right">
            <table style="width: 40%; margin:0px;">
                <tr>
                    <td style="padding: 0px; margin: 0px; text-align: center;">
                        Jakarta, Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br/>
                        <img src="{{ $ttd }}" alt="TTE" height="90px" style="position: relative; display: block; margin: 0 auto;" type="image/png">
                        <p><b>{{$nama}}</b></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>