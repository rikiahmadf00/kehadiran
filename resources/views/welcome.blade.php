<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Agenda Kegiatan</title>
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/core/core.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/css/demo_5/style.css">
    <link rel="shortcut icon" href="{{ asset('assets') }}/images/logo-kpppa.png" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/sweetalert2/sweetalert2.min.css">

    <style>
        body {
            margin-top: 20px;
        }

        .event-schedule-area .section-title .title-text {
            margin-bottom: 50px;
        }

        .event-schedule-area .table {
            margin-bottom: 0;
            width: 80%;
        }

        .event-schedule-area .table thead td,
        .event-schedule-area .table thead th {
            border-bottom-width: 1px;
            font-size: 20px;
            font-weight: 600;
            color: #252525;
        }

        .event-schedule-area .table td,
        .event-schedule-area .table th {
            border: 1px solid #b7b7b7;
            padding-left: 30px;
        }

        .event-schedule-area .table tbody th .heading,
        .event-schedule-area .table tbody td .heading {
            font-size: 16px;
            text-transform: capitalize;
            margin-bottom: 16px;
            font-weight: 500;
            color: #252525;
            margin-bottom: 6px;
        }

        .event-schedule-area .table tbody th span,
        .event-schedule-area .table tbody td span {
            color: #01AEE1;
            font-size: 18px;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
        }

        .event-schedule-area .table tbody th span.date,
        .event-schedule-area .table tbody td span.date {
            color: #656565;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
        }

        .event-schedule-area .table tbody th p {
            font-size: 14px;
            margin: 0;
            font-weight: normal;
        }

        .event-schedule-area-two .section-title .title-text h2 {
            margin: 0px 0 15px;
        }

        .event-schedule-area-two .primary-btn {
            margin-top: 40px;
        }

        .event-schedule-area-two .table {
            -webkit-box-shadow: 0 1px 30px rgba(0, 0, 0, 0.1);
            box-shadow: 0 1px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 0;
        }

        .event-schedule-area-two .table thead {
            background-color: #656565;
            color: #fff;
            font-size: 20px;
        }

        .event-schedule-area-two .table thead tr th {
            padding: 20px;
            border: 0;
        }

        .event-schedule-area-two .table tbody {
            background: #fff;
        }

        .event-schedule-area-two .table tbody tr.inner-box {
            border-bottom: 1px solid #dee2e6;
        }

        .event-schedule-area-two .table tbody tr th {
            border: 0;
            padding: 30px 20px;
            vertical-align: middle;
        }

        .event-schedule-area-two .table tbody tr th .event-date {
            color: #252525;
            text-align: center;
        }

        .event-schedule-area-two .table tbody tr th .event-date span {
            font-size: 50px;
            line-height: 50px;
            font-weight: normal;
        }

        .event-schedule-area-two .table tbody tr td {
            padding: 30px 20px;
            vertical-align: middle;
        }

        .event-schedule-area-two .table tbody tr td .r-no span {
            color: #252525;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap h3 a {
            font-size: 20px;
            line-height: 20px;
            color: #cf057c;
            -webkit-transition: all 0.4s;
            -o-transition: all 0.4s;
            transition: all 0.4s;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap h3 a:hover {
            color: #cf057c;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .categories {
            display: -webkit-inline-box;
            display: -ms-inline-flexbox;
            display: inline-flex;
            margin: 10px 0;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .categories a {
            color: #01AEE1;
            font-size: 12pt;
            margin-left: 10px;
            -webkit-transition: all 0.4s;
            -o-transition: all 0.4s;
            transition: all 0.4s;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .categories a:before {
            content: "\f041";
            font-family: fontawesome;
            padding-right: 5px;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .time span {
            font-size: 12pt;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .organizers {
            display: -webkit-inline-box;
            display: -ms-inline-flexbox;
            display: inline-flex;
            margin: 10px 0;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .organizers a {
            color: #01AEE1;
            font-size: 12pt;
            -webkit-transition: all 0.4s;
            -o-transition: all 0.4s;
            transition: all 0.4s;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .organizers a:hover {
            color: #01AEE1;
        }

        .event-schedule-area-two .table tbody tr td .event-wrap .organizers a:before {
            content: "\f007";
            font-family: fontawesome;
            padding-right: 5px;
        }

        .event-schedule-area-two .table tbody tr td .primary-btn {
            margin-top: 0;
            text-align: center;
        }

        .event-schedule-area-two .table tbody tr td .event-img img {
            width: 100px;
            height: 100px;
            border-radius: 8px;
        }

        .text-white {
            color: #fff !important;
        }

        .img-logo {
            width: 10%;
        }

        @media (max-width: 576px) {
            .img-logo {
                width: 30%;
            }
        }
        /* .btn-primary, .btn-primary:active, .btn-primary:visited {
            background-color: #01AEE1 !important;
            border-color: #01AEE1;
        }
        .btn-primary:hover {
            background-color: #038bb4 !important;
            border-color: #038bb4;
        } */
        .disabled-link {
            cursor: not-allowed;
            border-color: #656565;
            pointer-events: none;
            background-color: #656565; 
            text-decoration: none;
            opacity: 0.6;
        }

        footer {
            text-align: center;
            verticaltext-align: center;
            bottom: 0;
            width: 100%;
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
    </style>
</head>

<body>

    <div class="event-schedule-area-two bg-color pad100">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <img src="{{ asset('assets/images/logo-kpppa.png') }}" class="img-logo" alt="">
                        <div class="title-text">
                            <h3>Agenda Kegiatan</h3>
                        </div>
                        <h4>
                            KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK<br>
                            REPUBLIK INDONESIA
                        </h4>
                    </div>
                </div>
                <!-- /.col end-->
            </div>
            <!-- row end-->
            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <h5>Tanggal : {{\Carbon\Carbon::now()->translatedFormat('j F Y')}}</h5>
                        <table class="table mt-3" style="width: 100%">
                            <thead>
                                <tr>
                                    <th class="text-center text-white" scope="col">No</th>
                                    <th class="text-center text-white" scope="col" colspan="2">Agenda Kegiatan</th>
                                    <th class="text-center text-white" scope="col">Presensi Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($no=1)
                                @php($waktu = date('H:i:s'))
                                @if($apel->status == 1)
                                <?php
                                    $link = '';
                                    if(!($waktu >= $apel->jam_mulai && $waktu <= $apel->jam_selesai)){
                                        $link = 'disabled-link';    
                                    }
                                ?> 
                                <tr class="inner-box">
                                    <td class="text-center">
                                        <div class="r-no">
                                            <span>{{$no++}}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="event-img">
                                            <img src="{{asset('assets/images/logo-kpppa.png')}}"
                                                alt="" />
                                        </div>
                                    </td>
                                    <td class="text-wrap">
                                        <div class="event-wrap">
                                            <h3><a href="javascript:;">{{$apel->agenda}}</a></h3>
                                            <div class="organizers">
                                                <a href="javascript:;">{{$apel->pelaksana}}</a>
                                            </div>
                                            <div class="categories">
                                                <a href="javascript:;">{{$apel->tempat}}</a>
                                            </div>
                                            <div class="meta">
                                                <div class="time">
                                                    <span><i class="fa fa-clock-o"></i> {{date('H:i',strtotime($apel->jam_mulai))}} Wib s.d. {{date('H:i',strtotime($apel->jam_selesai))}} Wib</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="primary-btn">
                                            <a class="btn btn-primary btn-block {{$link}}" href="{{ url('/'.$apel->slug) }}" disabled>Presensi</a>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                                @foreach ($agenda as $val)     
                                <?php
                                    $link = '';
                                    $link_konfirmasi = '';
                                    if($val->tanggal != date('Y-m-d')){
                                        $link = 'disabled-link';    
                                    }else{
                                        if(!($waktu >= $val->jam_mulai && $waktu <= $val->jam_selesai)){
                                            $link = 'disabled-link'; 
                                        }
                                    }

                                    $waktu_konfirmasi = now();
                                    if(!($val->tgl_konfirmasi_mulai <= $waktu_konfirmasi  && $val->tgl_konfirmasi_selesai >= $waktu_konfirmasi)){
                                        $link_konfirmasi = 'disabled-link'; 
                                    }
                                ?> 
                                
                                    <tr class="inner-box">
                                        <td class="text-center">
                                            <div class="r-no">
                                                <span>{{$no++}}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="event-img">
                                                <img src="{{asset('assets/images/agenda2.png')}}" alt="" />
                                            </div>
                                        </td>
                                        <td class="text-wrap">
                                            <div class="event-wrap">
                                                <h3><a>{{$val->agenda}}</a></h3>
                                                <div class="organizers">
                                                    <a>{{$val->pelaksana}}</a>
                                                </div>
                                                <div class="categories">
                                                    <a>{{$val->tempat}}</a>
                                                </div>
                                                <div class="meta">
                                                    <div class="time">
                                                        <span><i class="fa fa-calendar"></i> {{date('d-m-Y',strtotime($val->tanggal))}}</span>&nbsp;&nbsp;
                                                        <span><i class="fa fa-clock-o"></i> {{date('H:i',strtotime($val->jam_mulai))}} Wib s.d. {{date('H:i',strtotime($val->jam_selesai))}} Wib</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="primary-btn">
                                                @if($val->is_emeeting != 1 && $val->id == 513)
                                                <a class="btn btn-success btn-block {{$link_konfirmasi}}" href="{{ url('/konfirmasi-kehadiran/'.$val->slug) }}">Konfirmasi</a><br>
                                                @endif
                                                <a class="btn btn-primary btn-block {{$link}}" href="{{ url('/'.$val->slug) }}">Presensi</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <!-- Jika agenda tidak ada dan bukan hari senin -->
                                
                                @if(count($agenda) == 0 && ($apel->status != 1))
                                <tr class="inner-box">
                                    <td class="text-center" colspan="4">
                                        <div class="r-no">
                                            Agenda tidak tersedia
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                        
                    </div>
                </div>
                <!-- /col end-->
            </div>
            <!-- /row end-->
        </div>
        <footer>
            <p class="text-muted text-center">Copyright © {{date('Y')}} <a href="https://kemenpppa.go.id" target="_blank">KemenPPPA</a>. All rights reserved</p>
        </footer>

    </div>

    <script src="{{asset('assets')}}/vendors/core/core.js"></script>
    <script src="{{asset('assets')}}/vendors/sweetalert2/sweetalert2.min.js"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });

        @if (Session::has('error'))
            Swal.fire('{{ Session::get("error") }}', '', 'warning');
            // Toast.fire({
            //     icon: 'error',
            //     title: '{{ Session::get("error") }}'
            // })
        @endif

        @if (Session::has('success'))
            Swal.fire('{{ Session::get("success") }}', '', 'success');
            // Toast.fire({
            //     icon: 'success',
            //     title: '{{ Session::get("success") }}'
            // })
        @endif
        
    </script>
</body>

</html>
