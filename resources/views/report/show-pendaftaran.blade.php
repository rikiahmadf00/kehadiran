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

@push('script')
    <script>
        @if (Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get("success") }}'
            })
        @endif
        
        @if (Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get("error") }}'
            })
        @endif
    </script>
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
                { data: 'nama', name: 'nama' }, //1
                { 
                    data: null, 
                    name: 'tempat_tanggal_lahir',
                    render: function(data, type, row) {
                        let tempat = data.tempat_lahir ? data.tempat_lahir : '';
                        let tanggal = data.tanggal_lahir ? moment(data.tanggal_lahir).format('D-M-YYYY') : '';
                        
                        if (!tempat && !tanggal) {
                            return '<div style="white-space: normal;">-</div>';
                        } else if (!tempat) {
                            return '<div style="white-space: normal;">' + tanggal + '</div>';
                        } else if (!tanggal) {
                            return '<div style="white-space: normal;">' + tempat + '</div>';
                        } else {
                            return '<div style="white-space: normal;">' + tempat + ', ' + tanggal + '</div>';
                        }
                    }
                }, //2
                { 
                    data: 'jenis_kelamin', 
                    name: 'jenis_kelamin',
                    render: function(data, type, row) {
                        let gender = '-';
                        if (data === 'L') {
                            gender = 'Laki-laki';
                        } else if (data === 'P') {
                            gender = 'Perempuan';
                        }
                        return '<div class="text-center">' + gender + '</div>';
                    }
                },//3
                { 
                    data: 'nik', 
                    name: 'nik',
                    render: function(data, type, row) {
                        return '<div class="text-center">' + (data ? data : '-') + '</div>';
                    }
                },//4
                { 
                    data: 'mulai_bekerja', 
                    name: 'mulai_bekerja',
                    render: function(data, type, row) {
                        return '<div class="text-center">' + (data ? moment(data).format('D-M-YYYY') : '-') + '</div>';
                    }
                },//5
                { 
                    data: 'unit_kerja', 
                    name: 'unit_kerja',
                    render: function(data, type, row) {
                        return '<div style="white-space: normal;">' + data + '</div>';
                    }
                },//6
                { 
                    data: 'simpanan_pokok', 
                    name: 'simpanan_pokok',
                    render: function(data, type, row) {
                        if (data) {
                            return '<div style="text-align: end;">Rp. ' + parseInt(data).toLocaleString('id-ID') + '</div>';
                        } else {
                            return '<div style="text-align: end;">-</div>';
                        }
                    }
                },//6
                { 
                    data: 'simpanan_wajib', 
                    name: 'simpanan_wajib',
                    render: function(data, type, row) {
                        if (data) {
                            return '<div style="text-align: end;">Rp. ' + parseInt(data).toLocaleString('id-ID') + '</div>';
                        } else {
                            return '<div style="text-align: end;">-</div>';
                        }
                    }
                },//6
                { 
                    data: 'simpanan_sukarela', 
                    name: 'simpanan_sukarela',
                    render: function(data, type, row) {
                        if (data) {
                            return '<div style="text-align: end;">Rp. ' + parseInt(data).toLocaleString('id-ID') + '</div>';
                        } else {
                            return '<div style="text-align: end;">-</div>';
                        }
                    }
                },//6
                { 
                    data: null, 
                    orderable: false, 
                    searchable: false,
                    render: function(data, type, row) {
                        return '<div class="text-center">' +
                            '<a href="{{ url("report/unduh-pdf-pendaftaran") }}/' + row.id + '" class="btn btn-sm btn-primary" target="_blank">Unduh PDF</a>' +
                            '</div>';
                    }
                },//7
            ],
        });

        function unduh_pdf(params) {
            // var agenda = $('#id_agenda').val();
            var agenda = '{{ $show_agenda->id }}';
            window.open(
                '{{ url("report/unduh-pendaftaran-pdf") }}/' + agenda,
                '_blank'
            );
        }
        function unduh_excel(params) {
            // var agenda = $('#id_agenda').val();
            var agenda = '{{ $show_agenda->id }}';
            window.open(
                '{{ url("report/unduh-pendaftaran-excel") }}/' + agenda,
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
                    <h6 class="card-title">{{$show_agenda->agenda}}</h6>
                    <a href="{{url('agenda')}}" class="btn btn-primary">Kembali ke Agenda</a>
                    <a href="javascript:;" onclick="unduh_pdf()" class="btn btn-danger btn-icon-text"><i class="fa fa-file-pdf-o"></i> Unduh PDF</a>
                    <a href="javascript:;" onclick="unduh_excel()" class="btn btn-success btn-icon-text"><i class="fa fa-file-excel-o"></i> Unduh Excel</a>
                    <div class="table-responsive mt-3">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Tempat, Tanggal Lahir</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-center">NIK</th>
                                    <th class="text-center">Mulai Bekerja</th>
                                    <th class="text-center">Departemen/Divisi/Group (terakhir)</th>
                                    <th class="text-center">Simpanan Pokok</th>
                                    <th class="text-center">Simpanan Wajib</th>
                                    <th class="text-center">Simpanan Sukarela</th>
                                    <th class="text-center">Aksi</th>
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
