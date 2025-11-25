@extends('layouts.app')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('js')
    <script src="{{ asset('assets') }}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>

    <script>
        $(function() {
            "use strict";

            $(function() {
                $("#dataApel").DataTable({
                    aLengthMenu: [
                        [10, 30, 50, -1],
                        [10, 30, 50, "All"],
                    ],
                    iDisplayLength: 10,
                    language: {
                        search: "",
                    },
                    paging: true,
                    lengthChange: true,
                    searching: true,
                    ordering: true,
                    responsive: true,
                    info: true,
                    autoWidth: true,
                    scrollX: true,
                });
                $("#dataApel").each(function() {
                    var datatable = $(this);
                    // SEARCH - Add the placeholder for Search and Turn this into in-line form control
                    var search_input = datatable
                        .closest(".dataTables_wrapper")
                        .find("div[id$=_filter] input");
                    search_input.attr("placeholder", "Search");
                    search_input.removeClass("form-control-sm");
                    // LENGTH - Inline-Form control
                    var length_sel = datatable
                        .closest(".dataTables_wrapper")
                        .find("div[id$=_length] select");
                    length_sel.removeClass("form-control-sm");
                });
            });

            $(function() {
                $("#dataRapat").DataTable({
                    aLengthMenu: [
                        [10, 30, 50, -1],
                        [10, 30, 50, "All"],
                    ],
                    iDisplayLength: 10,
                    language: {
                        search: "",
                    },
                    paging: true,
                    lengthChange: true,
                    searching: true,
                    ordering: true,
                    responsive: true,
                    info: true,
                    autoWidth: true,
                    scrollX: true,
                });
                $("#dataRapat").each(function() {
                    var datatable = $(this);
                    // SEARCH - Add the placeholder for Search and Turn this into in-line form control
                    var search_input = datatable
                        .closest(".dataTables_wrapper")
                        .find("div[id$=_filter] input");
                    search_input.attr("placeholder", "Search");
                    search_input.removeClass("form-control-sm");
                    // LENGTH - Inline-Form control
                    var length_sel = datatable
                        .closest(".dataTables_wrapper")
                        .find("div[id$=_length] select");
                    length_sel.removeClass("form-control-sm");
                });
            });
        });

        $(document).ready(function() {
            $('input[type=radio]').change(function() {
                var containerId = $(this).data('container');
                // Menampilkan atau menyembunyikan container berdasarkan status radio button
                $('[id^="container"]').hide();
                $('#' + containerId).show();

                var table = $('#' + containerId + ' table').DataTable();
                table.draw(); // reload DataTable

            });

            var defaultContainerId = $('input[type=radio]:checked').data('container');
            $('[id^="container"]').hide(); // Semua container disembunyikan
            $('#' + defaultContainerId).show(); // Menampilkan container yang sesuai dengan radio default
        });
    </script>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Report</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Rekap Data Absensi</h6>
                    <div style="margin: 25px">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="optionA"
                                data-container="containerA">
                            <label class="form-check-label" for="optionA">
                                Report Apel Pagi
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="optionB"
                                data-container="containerB" checked>
                            <label class="form-check-label" for="optionB">
                                Report Eksternal
                            </label>
                        </div>
                    </div>
                    <div class="table-responsive" id="containerA">
                        <table class="table" id="dataApel">
                            <thead>
                                <tr>
                                    <th>Agenda</th>
                                    <th>Tanggal</th>
                                    <th>Nama</th>
                                    <th>Unit Kerja</th>
                                    <th>Instansi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($apel as $data)
                                    <tr>
                                        <td>{{ $data->agenda }}</td>
                                        <td>{{ Carbon\Carbon::parse($data->tgl)->format('Y-m-d') }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->unit_kerja }}</td>
                                        <td>{{ $data->instansi_asal }}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                    <div class="table-responsive" id="containerB">
                        <table class="table" id="dataRapat">
                            <thead>
                                <tr>
                                    <th>Agenda</th>
                                    <th>Tanggal</th>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Unit Kerja</th>
                                    <th>Instansi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rapat as $data)
                                    <tr>
                                        <td>{{ $data->agenda }}</td>
                                        <td>{{ Carbon\Carbon::parse($data->tgl)->format('Y-m-d') }}</td>
                                        <td>{{ $data->nip }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->jabatan }}</td>
                                        <td>{{ $data->unit_kerja }}</td>
                                        <td>{{ $data->instansi_asal }}</td>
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
