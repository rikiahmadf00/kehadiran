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
        @if ($agenda->tipe != 3)
            <span class="text judul">DAFTAR PRESENSI KEGIATAN</span><br>
        @endif
        <span class="text agenda">{{$agenda ? $agenda->agenda : '-'}}</span><br>
        <span class="text agenda">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</span><br>
        <!--<span class="text agenda">Tanggal {{$agenda ? \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('j F Y') : '-'}}</span>-->
        @if ($agenda->tipe != 3)
            <span class="text agenda">Tanggal {{$agenda ? \Carbon\Carbon::parse($tanggal)->translatedFormat('j F Y') : '-'}}</span>
        @endif
    </div>
    <br>
    <table class="table table-bordered">
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Nama</th>
            <th class="text-center">NIP</th>
            <th class="text-center">Tanggal {{ $agenda->tipe == 3 ? "Pendaftaran" : "Presensi"}}</th>
            @if(@$agenda->id != 2 || @$agenda->tipe != 3)
            <th class="text-center">Instansi Asal</th>
            @endif
            <th class="text-center">Jabatan</th>
            <th class="text-center">Tingkat Jabatan</th>
            <th class="text-center">Unit Kerja</th>
            <th class="text-center">Email/No HP</th>
            <th class="text-center">JK</th>
            {{-- <th class="text-center">Peserta</th> --}}
            @if(@$agenda->nik == 2 && @$agenda->tipe == 2)
            <th class="text-center">NIK</th>
            @endif
            @if(@$agenda->tipe_tempat == 2 && @$agenda->tipe == 2)
            <th class="text-center">Rekening</th>
            @endif
            @if(@$agenda->tipe == 2)
            <th class="text-center">Tandatangan</th>
            @endif
        </tr>
        @foreach ($result as $index => $res)
        <tr>
            <td class="text-center">{{$res->nomor}}</td>
            <td>{{$res->nama}}</td>
            <td>{{$res->nip}}</td>
            <td>{{date('d-m-Y H:i:s', strtotime($res->tgl))}}</td>
            @if(@$agenda->id != 2 || @$agenda->tipe != 3)
            <td>{{$res->instansi_asal}}</td>
            @endif
            <td>{{$res->jabatan}}</td>
            <td>{{$res->tingkat_jabatan}}</td>
            <td>{{$res->unit_kerja}}</td>
            <td>{{$res->email}} / {{$res->hp}}</td>
            <td class="text-center">{{$res->jenis_kelamin}}</td>
            {{-- <td>{{$res->peserta}}</td> --}}
            @if(@$agenda->nik == 2 && @$agenda->tipe == 2)
            <td>{{@$res->nik}}</td>
            @endif
            @if(@$agenda->tipe_tempat == 2 && @$agenda->tipe == 2)
            <td>{{$res->rekening}} ({{$res->bank}}) @if($res->nama_pemilik_rekening) a.n {{$res->nama_pemilik_rekening}} @endif</td>
            @endif
            @if(@$agenda->tipe == 2)
            <td>
                @if($res->ttd_base64 == null)
                    <img src="data:image/png;base64,{{ $res->ttd }}" alt="Base64 Image" width="100px">
                @else
                    <img src="{{ $res->ttd_base64 }}" alt="Base64 Image" width="100px">
                @endif
            </td>
            @endif
        </tr>
        @endforeach
    </table>
  
</body>
</html>