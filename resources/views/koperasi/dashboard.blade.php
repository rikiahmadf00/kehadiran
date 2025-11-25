@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('js')
    <script src="{{ asset('assets') }}/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/progressbar.js/progressbar.min.js"></script>
@endpush
@push('script')
    <script>
        $(function() {
            'use strict'
            
        });
    </script>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Koperasi</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow">
                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="justify-content-between align-items-baseline text-center">
                                <h6 class="card-title mb-0">Jumlah</h6>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-xl-12 text-center">
                                    <h3 class="mb-2">{{ $pendaftaran }}</h3>
                                    <div class="align-items-baseline">
                                        <p class="text-default">
                                            <span>Pendaftar</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0">Jumlah Sudah Memilih <br>Kandidat</h6>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-xl-12 text-center">
                                    <h3 class="mb-2">{{ $voting_kandidat }}</h3>
                                    <div class="text-center align-items-baseline">
                                        <p class="text-success">
                                            <span>{{ round(($voting_kandidat / $pendaftaran) * 100) }}%</span>
                                            <i data-feather="check" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="apexChart2" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0">Jumlah Belum Memilih <br>Kandidat</h6>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-xl-12 text-center">
                                    <h3 class="mb-2">{{ $pendaftaran - $voting_kandidat }}</h3>
                                    <div class="text-center align-items-baseline">
                                        <p class="text-danger">
                                            <span>{{ round((($pendaftaran - $voting_kandidat) / $pendaftaran) * 100) }}%</span>
                                            <i data-feather="x" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="apexChart3" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
