@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('script')
    <script src="{{asset('assets')}}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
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
        
        function sync_emeeting(){
            Swal.fire({
                title: 'Sinkronisasi data dengan aplikasi eMeeting?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                $.ajax({ // Ambil Data Pegawai dari DB simpeg
                    url: '{{url("store-emeeting")}}/',
                    type: 'GET',
                    success: function (data) {
                        if(data == 1){
                             Swal.fire('Sinkronisasi Data Berhasil.', '', 'success');
                        }
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            })
        }

        $(function() {
            'use strict';
            $('[data-toggle="tooltip"]').tooltip()
            $(function() {
                $('#dataTableExample').DataTable({
                    "aLengthMenu": [
                        [10, 30, 50, -1],
                        [10, 30, 50, "All"]
                    ],
                    "iDisplayLength": 10,
                    "language": {
                        search: ""
                    }
                });
                $('#dataTableExample').each(function() {
                    var datatable = $(this);
                    // SEARCH - Add the placeholder for Search and Turn this into in-line form control
                    var search_input = datatable.closest('.dataTables_wrapper').find(
                        'div[id$=_filter] input');
                    search_input.attr('placeholder', 'Search');
                    search_input.removeClass('form-control-sm');
                    // LENGTH - Inline-Form control
                    var length_sel = datatable.closest('.dataTables_wrapper').find(
                        'div[id$=_length] select');
                    length_sel.removeClass('form-control-sm');
                });
            });

        });
    </script>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Agenda</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data Agenda</h6>
                    <a href="{{url('agenda/create')}}" class="btn btn-primary mb-3">Tambah Data</a>
                    <a href="#" onclick="sync_emeeting()" class="btn btn-success mb-3">Sync Emeeting</a>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="">Agenda</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Waktu</th>
                                    <th class="text-center">status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($no=1)
                                @foreach($result as $res)                                    
                                    <tr>
                                        <td class="text-center">{{$no++}}</td>
                                        <td>{{$res->agenda}}</td>
                                        <td class="text-center">{{date('d-m-Y',strtotime($res->tanggal))}}</td>
                                        <td class="text-center">{{date('H:i',strtotime($res->jam_mulai)) .'-' .date('H:i',strtotime($res->jam_selesai))}}</td>
                                        <td class="text-center">
                                            @if($res->status == 1)
                                            <h5><span class="badge badge-success">AKTIF</span></h5>
                                            @elseif($res->status == 2)
                                            <h5><span class="badge badge-danger">TIDAK AKTIF</span></h5>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($res->tipe == 2)
                                                <a href="{{url('konfirmasi-kehadiran/'.$res->id.'/show')}}" class="text-warning" data-toggle="tooltip" data-placement="top" title="Lihat data konfirmasi kehadiran"><i data-feather="paperclip"></i></a>
                                            @endif
                                            <a href="{{url('agenda/'.$res->id.'/edit')}}" class="text-primary"> <i data-feather="edit"></i></a>
                                            <a href="javascrpit:;" class="text-danger" onclick="deleteSwal('{{$res->id}}')"> <i data-feather="trash"></i></a>
                                            <form id="delete-form{{$res->id}}" action="{{ url('agenda/'.$res->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
