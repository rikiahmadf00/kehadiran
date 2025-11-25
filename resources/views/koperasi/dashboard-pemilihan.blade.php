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
            var jumlahKetuaData = <?php echo $jumlahKetua; ?>;
            var jumlahSekretarisData = <?php echo $jumlahSekretaris; ?>;
            var jumlahBendaharaData = <?php echo $jumlahBendahara; ?>;
            
            var jumlahKoordinatorData = <?php echo $jumlahKoordinator; ?>;
            var jumlahAnggotaIData = <?php echo $jumlahAnggota_i; ?>;
            var jumlahAnggotaIiData = <?php echo $jumlahAnggota_ii; ?>;
            
            var options = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahKetuaData.map(item => item.y) // Ambil hanya nilai jumlah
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
                    categories: jumlahKetuaData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        },
                        rotate: -45,
                        show: true
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Ketua'
                }
            };

            var apexBarChart = new ApexCharts(document.querySelector("#apexBar"), options);
            apexBarChart.render();

            var optionsSekretaris = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahSekretarisData.map(item => item.y) // Ambil hanya nilai jumlah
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
                    categories: jumlahSekretarisData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        },
                        rotate: -45,
                        show: true
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Sekretaris'
                }
            };

            var apexBarChartSekretaris = new ApexCharts(document.querySelector("#apexBarSekretaris"), optionsSekretaris);
            apexBarChartSekretaris.render();

            var optionsBendahara = {
                series: [{
                    name: 'Jumlah',
                    data: jumlahBendaharaData.map(item => item.y) // Ambil hanya nilai jumlah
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
                    categories: jumlahBendaharaData.map(item => item.name), // Gunakan NIP sebagai kategori
                    labels: {
                        formatter: function(val) {
                            return val;
                        },
                        style: {
                            fontSize: '12px'
                        },
                        rotate: -45,
                        show: true
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                title: {
                    text: 'Jumlah Bendahara'
                }
            };
            
            var apexBarChartBendahara = new ApexCharts(document.querySelector("#apexBarBendahara"), optionsBendahara);
            apexBarChartBendahara.render();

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
                        },
                        rotate: -45,
                        show: true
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

            var apexBarChart = new ApexCharts(document.querySelector("#apexBarKoordinator"), options);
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
                        },
                        rotate: -45,
                        show: true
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
                        },
                        rotate: -45,
                        show: true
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

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 text-center mb-3">
                    <h5>DASHBOARD PEMILIHAN PENGURUS DAN PENGAWAS KOPERASI <br> JUMLAH PEMILIH : <span class="badge badge-pill badge-primary" style="width: 30px;">{{$jumlahPemilih}}</span></h5>
                </div>
                <div class="col-xl-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <h6 class="card-title">Pemilihan Calon Pengurus Koperasi</h6>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Ketua</h6>
                                            <div id="apexBar"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Sekretaris</h6>
                                            <div id="apexBarSekretaris"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Bendahara</h6>
                                            <div id="apexBarBendahara"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <h6 class="card-title">Pemilihan Calon Pengawas Koperasi</h6>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Koordinator</h6>
                                            <div id="apexBarKoordinator"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Anggota I</h6>
                                            <div id="apexBarAnggotaI"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Dashboard Pemilihan Anggota II</h6>
                                            <div id="apexBarAnggotaIi"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
