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
                        }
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
                        }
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
                        }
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
                    <h6 class="card-title">Dashboard Kandidat Ketua Kepengurusan Koperasi<br>
                    Jumlah Pemilih <b>{{$jumlahVoting}}</b></h6>
                    <div id="apexBar"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Dashboard Kandidat Sekretaris Kepengurusan Koperasi</h6>
                    <div id="apexBarSekretaris"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Dashboard Kandidat Bendahara Kepengurusan Koperasi</h6>
                    <div id="apexBarBendahara"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
