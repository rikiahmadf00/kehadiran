@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.min.css">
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
            serverSide: false,
            dom: 'Bfrtip',
            buttons: [
                'excel'
            ],
            ajax: {
                url : '{{ url()->current() }}',
                data: function (d) {
                    d.agenda = $('#id_agenda').val();
                    d.tgl = $('#id_tgl').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex' }, //0
                { data: 'nama', name: 'nama' },//3
                { data: 'instansi_asal', name: 'instansi_asal'},//4
                { data: 'jabatan', name: 'jabatan' },//5
                { data: 'tingkat_jabatan', name: 'tingkat_jabatan'},//6
                { data: 'unit_kerja', name: 'unit_kerja' },//7
                { data: 'email', name: 'email' },//8
                { data: 'handphone', name: 'handphone' },//9
                { data: 'jenis_kelamin', name: 'jenis_kelamin' },//10
                { data: 'peserta', name: 'peserta' },//11
                
            ],
        });

        $('#search_agenda').on('click', function() {
            var agenda = $('#id_agenda').val();
            if (agenda == 2) {
                datatable.columns([11,12,13,14]).visible(false);
            } else {
                datatable.columns([11,12,13,14]).visible(true);
            }
            datatable.draw();
        });

        $(function() {
            'use strict';

            if ($('#datePickerExample').length) {
                var date = new Date();
                var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                $('#datePickerExample').datepicker({
                    format: "dd-mm-yyyy",
                    todayHighlight: true,
                    autoclose: true
                });
                
            }
        })

        function unduh_pdf(params) {
            var agenda = $('#id_agenda').val();
            var tgl = $('#id_tgl').val();
            window.open(
                '{{ url("report/unduh-pdf") }}?agenda=' + agenda + '&&tgl=' + tgl,
                '_blank'
            );
        }

    </script>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Konfirmasi Kehadiran</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data Konfirmasi Kehadiran</h6>
                    <a href="{{url('agenda')}}" class="btn btn-primary mb-3">Kembali ke Agenda</a>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Instansi Asal</th>
                                    <th class="text-center">Jabatan</th>
                                    <th class="text-center">Tingkat Jabatan</th>
                                    <th class="text-center">Unit Kerja</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">No Handphone</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-center">Jenis Peserta</th>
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
