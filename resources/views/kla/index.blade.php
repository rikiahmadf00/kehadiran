@extends('layouts.app')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush
@push('js')
    <script src="{{ asset('assets') }}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="{{ asset('assets') }}/js/data-table.js"></script>
    <script>
        @if (Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get('success') }}'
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
                    $("#deleteForm" + id).submit();
                }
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
                if ($('#datePickerExample').length) {
                    var urlParams = new URLSearchParams(window.location.search);
                    var defaultDate = urlParams.get('tgl') ? urlParams.get('tgl') : null;
                    $('#datePickerExample').datepicker({
                        format: "dd-mm-yyyy",
                        todayHighlight: true,
                        autoclose: true
                    }).datepicker('setDate', defaultDate);
                    
                }
            });

        });
    </script>
@endpush
@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kla</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Persetujuan Harmonisasi Rancangan Perpres KLA</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%; text-align: center">No</th>
                                    <th style="width: 15%; text-align: center">NIP</th>
                                    <th style="width: 20%; text-align: center">Nama</th>
                                    <th style="width: 15%; text-align: center">Jabatan</th>
                                    <th style="width: 20%; text-align: center">Instansi</th>
                                    <th style="width: 10%; text-align: center; word-wrap: break-word; white-space: normal;">Nomor Telepon</th>
                                    <th style="width: 10%; text-align: center">Email</th>
                                    <th style="width: 10%; text-align: center; word-wrap: break-word; white-space: normal;">Persetujuan Harmonisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($no = 1)
                                @foreach (@$result as $item)
                                    <tr>
                                        <td style="width: 5%; text-align: center">{{ $no++ }}</td>
                                        <td style="word-wrap: break-word; white-space: normal;">{{ $item->nip }}</td>
                                        <td style="word-wrap: break-word; word-break: break-word; white-space: normal;">{{ $item->nama }}</td>
                                        <td style="word-wrap: break-word; word-break: break-word; white-space: normal;">{{ $item->jabatan }}</td>
                                        <td style="word-wrap: break-word; word-break: break-word; white-space: normal;">{{ $item->instansi }}</td>
                                        <td style="word-wrap: break-word; white-space: normal;">{{ $item->no_telepon_seluler }}</td>
                                        <td style="word-wrap: break-word; white-space: normal;">{{ $item->email }}</td>
                                        <td class="text-center" style="white-space: normal;">
                                            @if($item->persetujuan == 1)
                                                <h5><span class="badge rounded-pill bg-success text-white" style="width: 100%">Setuju</span></h5>
                                            @elseif($item->persetujuan == 2)
                                                <h5><span class="badge rounded-pill bg-warning text-white" style="width: 100%">Setuju dengan Catatan</span></h5>
                                            @else
                                                <h5><span class="badge rounded-pill bg-secondary text-white" style="width: 100%">-</span></h5>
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
