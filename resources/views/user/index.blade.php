@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('js')
    <script src="{{asset('assets')}}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
@endpush
@push('script')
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

        $(function() {
            'use strict';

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
            <li class="breadcrumb-item active" aria-current="page">Data User</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data User</h6>
                    <a href="{{url('user/create')}}" class="btn btn-primary mb-3">Tambah Data</a>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="">Nama</th>
                                    <th class="">Username</th>
                                    <th class="">Email</th>
                                    <th class="text-center">Level</th>
                                    <th class="text-center">status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($no=1)
                                @foreach($result as $res)                                    
                                    <tr>
                                        <td class="text-center">{{$no++}}</td>
                                        <td>{{$res->name}}</td>
                                        <td>{{$res->username}}</td>
                                        <td>{{$res->email}}</td>
                                        <td class="text-center">{{$res->level}}</td>
                                        <td class="text-center">
                                            @if($res->status == 1)
                                            <h5><span class="badge badge-success">AKTIF</span></h5>
                                            @elseif($res->status == 2)
                                            <h5><span class="badge badge-danger">TIDAK AKTIF</span></h5>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{url('user/'.$res->id.'/edit')}}" class="text-primary"> <i data-feather="edit"></i></a>
                                            @if(Auth::user()->id != $res->id)
                                            <a href="javascrpit:;" class="text-danger" onclick="deleteSwal('{{$res->id}}')"> <i data-feather="trash"></i></a>
                                            <form id="delete-form{{$res->id}}" action="{{ url('user/'.$res->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            @endif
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
