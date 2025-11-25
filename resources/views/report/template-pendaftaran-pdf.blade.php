<!DOCTYPE html>
<html>
<head>
    <title>Kehadiran - {{$agenda ? $agenda->agenda : ''}}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body h3 h5{
            font-family: sans-serif;
        }
        html { margin: 0.5cm}
        .text{
            font-family: sans-serif !important;
        }
        table tr{
            font-size: 9pt;
        }
        .text-center{
            text-align: center;
        }
        .judul{
            font-size: 14pt;
            font-weight: bold;
        }
        .agenda{
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        table tr th{
            background-color: #01AEE1;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="text-center">
        <br>
        <img src="data:image/png;base64,{{ $logo }}" alt="Base64 Image" width="100px"><br>
        <span class="text agenda">{{$agenda ? $agenda->agenda : '-'}}</span><br>
        <span class="text agenda">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</span><br>
    </div>
    <br>
    <table class="table table-bordered" style="width: 100%;">
        <tr>
            <th class="text-center" style="width: 2%">No</th>
            <th class="text-center" style="width: 15%;">Nama</th>
            <th class="text-center" style="width: 10%;">NIP</th>
            <th class="text-center" style="width: 7%;">Tanggal Pendaftaran</th>
            <th class="text-center" style="width: 8%;">Tempat, Tanggal Lahir</th>
            <th class="text-center" style="width: 7%">Jenis Kelamin</th>
            <th class="text-center" style="width: 10%">NIK</th>
            {{-- <th class="text-center" style="width: 7%">Mulai Bekerja</th> --}}
            <th class="text-center" style="width: 15%">Departemen/Divisi/Group (terakhir)</th>
            <th class="text-center" style="width: 5%">Simpanan Pokok (Rp)</th>
            <th class="text-center" style="width: 5%">Simpanan Wajib (Rp)</th>
            <th class="text-center" style="width: 5%">Simpanan Sukarela (Rp)</th>
            <th class="text-center" style="width: 7%">Tandatangan</th>
        </tr>
        @foreach ($result as $res)
        <tr>
            <td class="text-center">{{$res['nomor']}}</td>
            <td>{{$res['nama']}}</td>
            <td class="text-center">{{$res['nip']}}</td>
            <td>{{date('d-m-Y H:i:s', strtotime($res['tgl']))}}</td>
            <td>{{$res['tempat_lahir']}}, <br>{{\Carbon\Carbon::parse($res['tanggal_lahir'])->translatedFormat('d F Y')}}</td>
            <td class="text-center">
                @if($res['jenis_kelamin'] == 'L')
                    Laki-laki
                @elseif($res['jenis_kelamin'] == 'P')
                    Perempuan
                @else
                    -
                @endif
            </td></td>
            <td class="text-center">{{$res['nik']}}</td>
            {{-- <td class="text-center">{{ \Carbon\Carbon::parse($res['mulai_bekerja'])->format('d-m-Y') }}</td> --}}
            <td>{{$res['unit_kerja']}}</td>
            <td class="text-right">{{ $res['simpanan_pokok'] !== null ? number_format($res['simpanan_pokok'], 0, ',', '.') : '-' }}</td>
            <td class="text-right">{{ $res['simpanan_wajib'] !== null ? number_format($res['simpanan_wajib'], 0, ',', '.') : '-' }}</td>
            <td class="text-right">{{ $res['simpanan_sukarela'] !== null ? number_format($res['simpanan_sukarela'], 0, ',', '.') : '-' }}</td>
            <td>
                @if($res['ttd_base64'] == null)
                    <img src="data:image/png;base64,{{ $res['ttd'] }}" alt="Base64 Image" width="80px">
                @else
                    <img src="{{ $res['ttd_base64'] }}" alt="Base64 Image" width="100px">
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>