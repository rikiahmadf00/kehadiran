@extends('layouts.app')
@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <style>
        .icon-big{
            width: 65px !important;
            height: 65px !important;
        }
    </style>
@endpush
@push('js')
    <script src="{{asset('assets')}}/vendors/chartjs/Chart.min.js"></script>
    <script src="{{asset('assets')}}/vendors/jquery.flot/jquery.flot.js"></script>
    <script src="{{asset('assets')}}/vendors/jquery.flot/jquery.flot.resize.js"></script>
    <script src="{{asset('assets')}}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="{{asset('assets')}}/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="{{asset('assets')}}/vendors/progressbar.js/progressbar.min.js"></script>

    <script src="{{asset('assets')}}/js/dashboard.js"></script>
    <script src="{{asset('assets')}}/js/datepicker.js"></script>
@endpush
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Dashboard</h4>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-12 stretch-card">
        <div class="row flex-grow">
            @if(count($result_agenda) > 0)
            @foreach ($result_agenda as $result)
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">{{$result['judul_agenda']}}</h6>
                            <div class="dropdown mb-2">
                                <button class="btn p-0" type="button" id="dropdownMenuButton" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye"
                                            class="icon-sm mr-2"></i> <span class="">View</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="edit-2"
                                            class="icon-sm mr-2"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="trash"
                                            class="icon-sm mr-2"></i> <span class="">Delete</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="#"><i
                                            data-feather="printer" class="icon-sm mr-2"></i> <span
                                            class="">Print</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="#"><i
                                            data-feather="download" class="icon-sm mr-2"></i> <span
                                            class="">Download</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8 col-md-12 col-xl-5">
                                <h3 class="mb-2">{{$result['absen']}}</h3>
                                <div class="d-flex align-items-baseline">
                                    <p class="text-success">
                                        <span>Konfirmasi Kehadiran : {{$result['konfirmasi']}}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 col-md-12 col-xl-7 text-right">
                                <i data-feather="tag" class="mr-2 icon-big"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <div class="col-md 12">
                <p>Tidak ada agenda</p>
            </div>
            @endif
        </div>
    </div>
</div> <!-- row -->
@endsection
