@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('js')
    <script src="{{ asset('assets') }}/vendors/apexcharts/apexcharts.min.js"></script>
@endpush
@push('script')
    <script>
        $(function() {
            'use strict'
            var jumlahKoordinatorData = <?php echo $jumlahKoordinator; ?>;
            var jumlahAnggotaIData = <?php echo $jumlahAnggotaI; ?>;
            var jumlahAnggotaIiData = <?php echo $jumlahAnggotaIi; ?>;

            var options = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahKoordinatorData.map(item => item.y) // Ambil hanya nilai jumlah
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    events: {
                        click: function(chart, w, e) {
                            // console.log(chart, w, e)
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        columnWidth: '45%',
                        distributed: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: jumlahKoordinatorData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Koordinator'
                }
            };

            var apexBarChart = new ApexCharts(document.querySelector("#apexBar"), options);
            apexBarChart.render();

            var optionsAnggotaI = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahAnggotaIData.map(item => item.y) // Ambil hanya nilai jumlah
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    events: {
                        click: function(chart, w, e) {
                            // console.log(chart, w, e)
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        columnWidth: '45%',
                        distributed: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: jumlahAnggotaIData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Anggota I'
                }
            };

            var apexBarChartAnggotaI = new ApexCharts(document.querySelector("#apexBarAnggotaI"), optionsAnggotaI);
            apexBarChartAnggotaI.render();

            var optionsAnggotaIi = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahAnggotaIiData.map(item => item.y) // Ambil hanya nilai jumlah
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    events: {
                        click: function(chart, w, e) {
                            // console.log(chart, w, e)
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        columnWidth: '45%',
                        distributed: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: jumlahAnggotaIiData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Anggota II'
                }
            };

            var apexBarChartAnggotaIi = new ApexCharts(document.querySelector("#apexBarAnggotaIi"), optionsAnggotaIi);
            apexBarChartAnggotaIi.render();
        })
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
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Dashboard Kandidat Koordinator Pengawas Koperasi <br>
                    Jumlah Pemilih <b>{{$jumlahVoting}}</b></h6>
                    <div id="apexBar"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Dashboard Kandidat Anggota I Pengawas Koperasi</h6>
                    <div id="apexBarAnggotaI"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Dashboard Kandidat Anggota II Pengawas Koperasi</h6>
                    <div id="apexBarAnggotaIi"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
