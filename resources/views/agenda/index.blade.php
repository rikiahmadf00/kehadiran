@extends('layouts.app')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
@endpush

@push('script')
    <script src="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="{{asset('assets')}}/vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="{{asset('assets')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script>
        @if (Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get("success") }}'
            })
        @endif
        
        @if (Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get("error") }}'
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
        function copySlug(slug) {
            const mainRoot = window.location.origin;
            const fullUrl = `${mainRoot}/${slug}`;
            navigator.clipboard.writeText(fullUrl).then(function() {
                Toast.fire({
                    icon: 'success',
                    title: 'Berhasil disalin'
                })
            }).catch(function(error) {
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal disalin'
                })
            });
        }
        function downloadQrCode(slug) {
            const mainRoot = window.location.origin;
            const fullUrl = `${mainRoot}/${slug}`;
            const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=800x800&data=${encodeURIComponent(fullUrl)}`;
            fetch(qrCodeUrl)
                .then(response => response.blob())
                .then(blob => {
                    const qrCodeCanvas = document.createElement('canvas');
                    const qrCodeImage = new Image();
                    qrCodeImage.src = URL.createObjectURL(blob);
                    qrCodeImage.onload = () => {
                        qrCodeCanvas.width = qrCodeImage.width;
                        qrCodeCanvas.height = qrCodeImage.height;
                        const ctx = qrCodeCanvas.getContext('2d');
                        ctx.drawImage(qrCodeImage, 0, 0);

                        // Add icon in the center
                        const iconSize = qrCodeCanvas.width * 0.2; // 20% of QR code size
                        const iconImage = new Image();
                        iconImage.src = '{{ asset("assets/images/icon-qr.png") }}'; // Replace with your icon path
                        iconImage.onload = () => {
                            const iconX = (qrCodeCanvas.width - iconSize) / 2;
                            const iconY = (qrCodeCanvas.height - iconSize) / 2;
                            ctx.drawImage(iconImage, iconX, iconY, iconSize, iconSize);

                            qrCodeCanvas.toBlob((finalBlob) => {
                                const file = new File([finalBlob], 'slug-qrcode-kehadiran.png', { type: 'image/png' });
                                const a = document.createElement('a');
                                a.href = URL.createObjectURL(file);
                                a.download = file.name;
                                document.body.appendChild(a);
                                a.click();
                                document.body.removeChild(a);
                            });
                        };
                    };
                })
                
                .catch(error => {
                    Toast.fire({
                        icon: 'error',
                        title: 'Gagal mengunduh QR Code'
                    });
                    console.error('Error downloading QR Code:', error);
                });
        }
        function cari() {
            var tgl = $('#id_tgl').val();
            var currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('tgl', tgl);
            window.location.href = currentUrl.toString();
        }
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
                    <div class="row">
                        <div class="col-sm-3 margin-b">
                            <a href="{{url('agenda/create')}}" class="btn btn-primary mb-3">Tambah Data</a>
                            <a href="#" onclick="sync_emeeting()" class="btn btn-success mb-3">Sync Emeeting</a>
                        </div>
                        <div class="col-sm-3 margin-b">
                            <div class="input-group date datepicker" id="datePickerExample">
                                <input type="text" class="form-control" name="tgl" id="id_tgl" placeholder="Pilih Tanggal" required><span class="input-group-addon"><i data-feather="calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-sm-1 margin-b mt-2 mt-sm-0" style="padding-right: 5px;">
                            <a href="javascript:;" class="btn btn-primary btn-block" onclick="cari()">Cari</a>
                        </div>
                        <div class="col-sm-1 margin-b  align-items-center" style="padding-right: 5px;">
                            <a href="{{url('agenda')}}" class="btn btn-outline-primary btn-block text-nowrap">Reset</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="">Agenda</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Waktu</th>
                                    <th class="text-center">Tipe</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Url</th>
                                    <th class="text-center">Laporan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($no=1)
                                @foreach($result as $res)                                    
                                    <tr>
                                        <td class="text-center">{{$no++}}</td>
                                        <td class="text-wrap">{{$res->agenda}}</td>
                                        <td class="text-center">{{date('d-m-Y',strtotime($res->tanggal))}}</td>
                                        <td class="text-center">{{date('H:i',strtotime($res->jam_mulai)) .'-' .date('H:i',strtotime($res->jam_selesai))}}</td>
                                        <td class="text-center">
                                            @if($res->tipe == 1)
                                                <h5><span class="badge badge-primary" style="width: 100px;">APEL</span></h5>
                                            @elseif($res->tipe == 2)
                                                <h5><span class="badge badge-info" style="width: 100px;">KEGIATAN</span></h5>
                                            @elseif($res->tipe == 3)
                                                <h5><span class="badge badge-warning" style="width: 100px;">PENDAFTARAN</span></h5>
                                            @elseif($res->tipe == 4)
                                                <h5><span class="badge badge-success" style="width: 100px;">BIMTEK</span></h5>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($res->status == 1)
                                            <h5><span class="badge badge-success">AKTIF</span></h5>
                                            @elseif($res->status == 2)
                                            <h5><span class="badge badge-danger">TIDAK AKTIF</span></h5>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="text-success" onclick="downloadQrCode('{{$res->slug}}')"> <i data-feather="image"></i></a>
                                            <a href="javascript:void(0);" class="text-primary" onclick="copySlug('{{$res->slug}}')"> <i data-feather="copy"></i></a>
                                        </td>
                                        <td class="text-center">
                                            {{-- @if($res->tipe == 2)
                                                <a href="{{url('konfirmasi-kehadiran/'.$res->id.'/show')}}" class="text-warning" data-toggle="tooltip" data-placement="top" title="Lihat data konfirmasi kehadiran"><i data-feather="paperclip"></i></a>
                                            @endif --}}
                                            <a href="{{url('report/'.$res->id.'/show?tgl='.$res->tanggal)}}" class="text-success" data-toggle="tooltip" data-placement="top" title="Laporan"><i data-feather="file-text"></i></a>
                                        </td>
                                        <td class="text-center">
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
