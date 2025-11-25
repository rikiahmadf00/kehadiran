@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/select2/select2.min.css">

    <style>
        @media (max-width: 767px) {
            .margin-b {
                margin-bottom: 10px;
            }
        }
    </style>
    
@endpush

@push('js')

    <script src="{{asset('assets')}}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/moment/moment.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.js"></script>
    <script src="{{asset('assets')}}/vendors/select2/select2.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script>
        @if (Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get("success") }}'
            })
        @endif

        deleteSwal = function(id) {
            Swal.fire({
                title: 'Yakin akan menghapus data?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.value) {
                    $("#delete-form"+id).submit();
                }
            })
        }
        
        var datatable = $('#dataTableExample').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url : '{{ url()->current() }}',
                data: function (d) {
                    var urlParams = new URLSearchParams(window.location.search);
                    d.agenda = $('#id_agenda').val() ?? null;
                    d.tgl = $('#id_tgl').val() ? $('#id_tgl').val() : (urlParams.get('tgl') ? urlParams.get('tgl') : null);
                }
            },
            columns: [
                { data: 'DT_RowIndex' }, //0
                // { data: 'agenda', name: 'agenda' }, //1
                { data: 'nama', name: 'nama' },//1
                { data: 'tgl', name: 'tgl' }, //2
                { data: 'instansi_asal', name: 'instansi_asal'},//3
                { data: 'jabatan', name: 'jabatan' },//4
                { data: 'tingkat_jabatan', name: 'tingkat_jabatan'},//5
                { data: 'unit_kerja', name: 'unit_kerja' },//6
                { data: 'email', name: 'email' },//7
                { data: 'hp', name: 'hp' },//8
                { data: 'jenis_kelamin', name: 'jenis_kelamin' },//9
                { data: 'peserta', name: 'peserta' },//10
                { data: 'nik', name: 'nik' },//11
                { data: 'bank', name: 'bank' },//12
                { data: 'nama_pemilik_rekening', name: 'nama_pemilik_rekening' },//13
                { data: 'rekening', name: 'rekening' },//14
                { data: 'ttd', name: 'ttd', orderable: false, searchable: false },//15
                
            ],
        });

        var agenda = {{ $show_agenda->id }};
        var tipe = {{ $show_agenda->tipe }};
        var tipe_tempat = {{ $show_agenda->tipe_tempat }};
        var nik = {{ $show_agenda->nik ? $show_agenda->nik : 1 }};
        // console.log(tipe_tempat)
        if (agenda == 2) {
            datatable.columns([1,11,12,13,14,15]).visible(false);
        } else {
            if (tipe == 3) {
                datatable.columns([1,4,11,12,13,14,15]).visible(false);
            } else {
                if (tipe_tempat == 2){
                    datatable.columns([12,13,14]).visible(true);
                }else{
                    datatable.columns([12,13,14]).visible(false);
                }
                if (nik == 2){
                    datatable.columns([11]).visible(true);
                }else{
                    datatable.columns([11]).visible(false);
                }
            }
        }
        datatable.draw();

        $('#search_agenda').on('click', function() {
            // var agenda = $('#id_agenda').val();
            var agenda = {{ $show_agenda->id }};
            var tipe = {{ $show_agenda->tipe }};
            // console.log(tipe)
            if (agenda == 2) {
                datatable.columns([1,11,12,13,14]).visible(false);
            } else {
                if (tipe == 3) {
                    datatable.columns([1,1,4,11,12,13]).visible(false);
                } else {
                    if (tipe_tempat == 2){
                        datatable.columns([11,12,13,14]).visible(true);
                    }else{
                        datatable.columns([11,12,13,14]).visible(false);
                    }
                }
            }
            datatable.draw();
        });

        $(function() {
            'use strict';
            $('.select2').select2();
            
            if ($('#datePickerExample').length) {
                var date = new Date();
                var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                var urlParams = new URLSearchParams(window.location.search);
                var defaultDate = urlParams.get('tgl') ? new Date(urlParams.get('tgl')) : null;
                $('#datePickerExample').datepicker({
                    format: "dd-mm-yyyy",
                    todayHighlight: true,
                    autoclose: true
                }).datepicker('setDate', defaultDate);
                
            }
        })

        function unduh_pdf(params) {
            // var agenda = $('#id_agenda').val();
            var agenda = '{{ $show_agenda->id }}';
            var tgl = $('#id_tgl').val();
            window.open(
                '{{ url("report/unduh-pdf") }}?agenda=' + agenda + '&tgl=' + tgl,
                '_blank'
            );
        }

        function unduh_excel(params) {
            // var agenda = $('#id_agenda').val();
            var agenda = '{{ $show_agenda->id }}';
            window.open(
                '{{ url("report/unduh-excel") }}/' + agenda,
                '_blank'
            );
        }

    </script>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data Laporan Kegiatan <br> {{$show_agenda->agenda}}</h6>
                        <a href="{{url('agenda')}}" class="btn btn-primary">Kembali ke Agenda</a>
                        {{-- <div class="row mt-3">
                            <div class="col-sm-3 margin-b">
                                <div class="input-group date datepicker" id="datePickerExample">
                                    <input type="text" class="form-control" name="tgl" id="id_tgl" placeholder="Pilih Tanggal" required><span class="input-group-addon"><i data-feather="calendar"></i></span>
                                </div>
                            </div>
                            <a href="{{url('report/unduh-pdf?agenda='.$show_agenda->id.'&tgl='.$show_agenda->tanggal)}}" class="btn btn-secondary btn-icon-text" target="_blank"> <i class="btn-icon-prepend" data-feather="download"></i> Unduh PDF</a>
                        </div> --}}
                    {{-- <p>*Data yang pertama ditampilkan perhari ini</p> --}}
                    <div class="row mb-3 mt-3">
                        {{-- <div class="col-sm-3 margin-b">
                            <select name="agenda" class="select2" id="id_agenda">
                                <option value="">Pilih agenda</option>
                                @foreach ($agenda as $item)
                                    <option value="{{$item->id}}">{{$item->agenda}}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-sm-3 margin-b">
                            <div class="input-group date datepicker" id="datePickerExample">
                                <input type="text" class="form-control" name="tgl" id="id_tgl" placeholder="Pilih Tanggal" required><span class="input-group-addon"><i data-feather="calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-sm-1 margin-b mt-0" style="padding-right: 5px;">
                            <a href="javascript:;" class="btn btn-primary btn-block" id="search_agenda">Cari</a>
                        </div>
                        <div class="col-sm-1 margin-b  align-items-center" style="padding-right: 5px;">
                            <a href="{{ url()->current() }}?tgl={{ request('tgl') }}" class="btn btn-outline-primary btn-block text-nowrap">Reset</a>
                        </div>
                        <div class="col-sm-2">
                            <a href="javascript:;" onclick="unduh_pdf()" class="btn btn-secondary btn-icon-text" style="width: 100%;"><i class="btn-icon-prepend" data-feather="download"></i> Unduh PDF</a>
                            {{-- <a href="{{url('report/unduh-pdf?agenda='.$show_agenda->id.'&tgl='.$show_agenda->tanggal)}}" class="btn btn-secondary btn-icon-text" target="_blank"> <i class="btn-icon-prepend" data-feather="download"></i> Unduh PDF</a> --}}
                        </div>
                        <div class="col-sm-2 margin-b">
                            <a href="javascript:;" onclick="unduh_excel()" class="btn btn-success btn-icon-text" style="width: 100%;"><i class="btn-icon-prepend" data-feather="file-text"></i> Unduh Excel</a>
                            {{-- <a href="{{url('report/unduh-pdf?agenda='.$show_agenda->id.'&tgl='.$show_agenda->tanggal)}}" class="btn btn-secondary btn-icon-text" target="_blank"> <i class="btn-icon-prepend" data-feather="download"></i> Unduh PDF</a> --}}
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <!--<th class="">Agenda</th>-->
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Instansi Asal</th>
                                    <th class="text-center">Jabatan</th>
                                    <th class="text-center">Tingkat Jabatan</th>
                                    <th class="text-center">Unit Kerja</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">No Handphone</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-center">Jenis Peserta</th>
                                    <th class="text-center">NIK</th>
                                    <th class="text-center">Bank</th>
                                    <th class="text-center">Nama Pemilik Rekening</th>
                                    <th class="text-center">No Rekening</th>
                                    <th class="text-center">Tanda Tangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
