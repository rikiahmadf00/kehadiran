<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pemilihan Pengurus dan Pengawas Koperasi</title>
    <!-- core:css -->
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/core/core.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- end plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/fonts/feather-font/css/iconfont.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/sweetalert2/sweetalert2.min.css">

    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/demo_5/style.css">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/vendors/signature-pad/css/jquery.signature.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('assets') }}/images/logo-kpppa.png" />

    <style>
        #sig canvas {
            width: 100% !important;
            height: auto;
        }

        .kbw-signature {
            width: 100%;
            height: 210px;
        }

        /* Styles for signature plugin v1.2.0. */
        .kbw-signature {
            display: inline-block;
            border: 1px solid #a0a0a0;
            -ms-touch-action: none;
        }

        .kbw-signature-disabled {
            opacity: 0.35;
        }

        .btn-check:checked+.btn-outline-primary,
        .btn-outline-primary.active,
        .btn-outline-primary:active {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: white;
            box-shadow: 0 0.25rem 0.5rem rgba(79, 70, 229, 0.6);
        }

        .btn-check {
            position: absolute;
            clip: rect(0, 0, 0, 0);
            pointer-events: none;
        }

        .floating-buttons {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .floating-buttons button {
            margin: 0 5px;
        }

        /* Contoh elemen floating di bawahnya (bisa Anda ganti dengan elemen sebenarnya) */
        .floating-element {
            height: 500px;
            background-color: #f0f8ff;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>
    <div class="main-wrapper">

        <!-- partial:../../partials/_navbar.html -->
        <div class="horizontal-menu">
            <nav class="navbar top-navbar">
                <div class="container">
                    <div class="navbar-content">
                        <a href="{{ url('/') }}" class="navbar-brand">
                            <img src="{{ asset('assets') }}/images/logo-kpppa.png" style="width:50px" />
                        </a>
                    </div>
                </div>
            </nav>

        </div>
        <!-- partial -->
        <div class="page-wrapper">
            <div class="page-content">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                    <h5>PEMILIHAN PENGURUS DAN PENGAWAS KOPERASI</h5>
                                    <h6 class="card-title">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</h6>
                                </div>
                                <form method="POST" action="{{ url('voting-koperasi/pengurus/store') }}" id="form-absen">
                                    @csrf
                                    <div class="form-group">
                                        <label for="exampleInputText1">NIP<span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <input type="number" class="form-control" name="nip" id="nip_search" placeholder="Ketik NIP Pegawai" required>
                                                    <div id="loader" style="display: none;">
                                                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/92/Loading_icon_cropped.gif" alt="Loading..." style="width: 20px; height: 20px;">
                                                    </div>
                                                </div>
                                            </div><!-- Col -->
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary" id="nip_button">Cari</button>
                                                </div>
                                            </div><!-- Col -->
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="nama">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukan Nama Lengkap" readonly required>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="jabatan">Jabatan</label>
                                            <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Masukan Jabatan" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="unit_kerja">Unit Kerja</label>
                                            <input type="text" class="form-control" id="unit_kerja" name="unit_kerja" placeholder="Masukan Unit Kerja" readonly>
                                        </div>
                                    </div>
                                    <div id="voting">
                                        <hr>
                                        <div class="text-center mb-4">
                                            <h5>Pemilihan Pengurus dan Pengawas Koperasi</h5>
                                        </div>
                                        @foreach ($datas as $data)
                                        <div class="row mb-2">
                                            <div class="card w-100">
                                                <div class="card-body text-center ">
                                                    <h5>{{$data['title']}}</h5>
                                                    <div class="row mt-2">
                                                        @foreach ($data['kandidats'] as $key => $kandidat)
                                                        <div class="col-md-4">
                                                            <div class="card w-100">
                                                                <div class="card-body text-center">
                                                                    <img src="{{asset('uploads/foto_voting').'/'.$kandidat['foto']}}"
                                                                        class="rounded-circle mb-4" width="120" height="120"
                                                                        alt="{{$kandidat['nama']}}" loading="lazy" />
                                                                    <h5 class="card-title">{{$kandidat['nama']}} <br>
                                                                        <span class="text-muted">{{$kandidat['jabatan']}}</span>
                                                                    </h5>
                                                                    <input type="radio" class="btn-check" name="{{$kandidat['tipe']}}" value="{{$kandidat['nip']}}"
                                                                        id="{{$kandidat['tipe'].$key}}" data-nama="{{$kandidat['nama']}}" autocomplete="off" required />
                                                                    <label class="btn btn-outline-primary" for="{{$kandidat['tipe'].$key}}">
                                                                        <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    {{-- <div class="row mb-2">
                                        <div class="card w-100">
                                            <div class="card-body text-center pb-0">
                                                <h5>Calon Sekretaris Pengruus Koperasi</h5>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Budi Santoso" loading="lazy" />
                                                                <h5 class="card-title">Budi Santoso <br>
                                                                    <span class="text-muted">Kepala Seksi SDM</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="sekretaris"
                                                                    value="123456789" id="sekretaris0" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="sekretaris0">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Dina Lestari" loading="lazy" />
                                                                <h5 class="card-title">Dina Lestari <br>
                                                                    <span class="text-muted">Kepala Subbag Umum</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="sekretaris"
                                                                    value="987654321" id="sekretaris1" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="sekretaris1">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/76.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Agus Prasetyo" loading="lazy" />
                                                                <h5 class="card-title">Agus Prasetyo <br>
                                                                    <span class="text-muted">Koordinator Lapangan</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="sekretaris"
                                                                    value="456789123" id="sekretaris2" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="sekretaris2">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="card w-100">
                                            <div class="card-body text-center pb-0">
                                                <h5>Calon Bendahara Pengurus Koperasi</h5>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Budi Santoso" loading="lazy" />
                                                                <h5 class="card-title">Budi Santoso <br>
                                                                    <span class="text-muted">Kepala Seksi SDM</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="Bendahara"
                                                                    value="123456789" id="bendahara0" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="bendahara0">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Dina Lestari" loading="lazy" />
                                                                <h5 class="card-title">Dina Lestari <br>
                                                                    <span class="text-muted">Kepala Subbag Umum</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="Bendahara"
                                                                    value="987654321" id="bendahara1" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="bendahara1">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/76.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Agus Prasetyo" loading="lazy" />
                                                                <h5 class="card-title">Agus Prasetyo <br>
                                                                    <span class="text-muted">Koordinator Lapangan</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="Bendahara"
                                                                    value="456789123" id="bendahara2" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="bendahara2">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="card w-100">
                                            <div class="card-body text-center pb-0">
                                                <h5>Calon Koordinator Pengawas Koperasi</h5>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Budi Santoso" loading="lazy" />
                                                                <h5 class="card-title">Budi Santoso <br>
                                                                    <span class="text-muted">Kepala Seksi SDM</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="koordinator"
                                                                    value="123456789" id="koordinator0" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="koordinator0">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Dina Lestari" loading="lazy" />
                                                                <h5 class="card-title">Dina Lestari <br>
                                                                    <span class="text-muted">Kepala Subbag Umum</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="koordinator"
                                                                    value="987654321" id="koordinator1" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="koordinator1">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/76.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Agus Prasetyo" loading="lazy" />
                                                                <h5 class="card-title">Agus Prasetyo <br>
                                                                    <span class="text-muted">Koordinator Lapangan</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="koordinator"
                                                                    value="456789123" id="koordinator2" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="koordinator2">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="card w-100">
                                            <div class="card-body text-center pb-0">
                                                <h5>Calon Anggota II Pengawas Koperasi</h5>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Budi Santoso" loading="lazy" />
                                                                <h5 class="card-title">Budi Santoso <br>
                                                                    <span class="text-muted">Kepala Seksi SDM</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_i"
                                                                    value="123456789" id="anggota_i0" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_i0">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Dina Lestari" loading="lazy" />
                                                                <h5 class="card-title">Dina Lestari <br>
                                                                    <span class="text-muted">Kepala Subbag Umum</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_i"
                                                                    value="987654321" id="anggota_i1" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_i1">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/76.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Agus Prasetyo" loading="lazy" />
                                                                <h5 class="card-title">Agus Prasetyo <br>
                                                                    <span class="text-muted">Koordinator Lapangan</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_i"
                                                                    value="456789123" id="anggota_i2" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_i2">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="card w-100">
                                            <div class="card-body text-center pb-0">
                                                <h5>Calon Anggota II Pengawas Koperasi</h5>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Budi Santoso" loading="lazy" />
                                                                <h5 class="card-title">Budi Santoso <br>
                                                                    <span class="text-muted">Kepala Seksi SDM</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_ii"
                                                                    value="123456789" id="anggota_ii1" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_ii1">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Dina Lestari" loading="lazy" />
                                                                <h5 class="card-title">Dina Lestari <br>
                                                                    <span class="text-muted">Kepala Subbag Umum</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_ii"
                                                                    value="987654321" id="anggota_ii2" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_ii2">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 grid-margin d-flex align-items-stretch">
                                                        <div class="card w-100">
                                                            <div class="card-body text-center">
                                                                <img src="https://randomuser.me/api/portraits/men/76.jpg"
                                                                    class="rounded-circle mb-4" width="120" height="120"
                                                                    alt="Foto Agus Prasetyo" loading="lazy" />
                                                                <h5 class="card-title">Agus Prasetyo <br>
                                                                    <span class="text-muted">Koordinator Lapangan</span>
                                                                </h5>
                                                                <input type="radio" class="btn-check" name="anggota_ii"
                                                                    value="456789123" id="anggota_ii3" autocomplete="off" required />
                                                                <label class="btn btn-outline-primary" for="anggota_ii3">
                                                                    <i class="btn-icon-prepend" data-feather="check-circle"></i> Pilih
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}

                                    <div class="floating-buttons d-grid gap-2 d-md-flex justify-content-md-center">
                                        <button type="button" onclick="preview()" class="btn btn-success d-flex align-items-center">
                                            <i class="me-2" data-feather="send"></i> Proses
                                        </button>
                                        <button type="button" onclick="location.reload()" class="btn btn-danger d-flex align-items-center">
                                            <i class="me-2" data-feather="refresh-cw"></i> Ulangi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal" tabindex="-1" role="dialog" id="previewModal">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Preview Data</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>
                            Apakah Anda sudah yakin dengan kandidat yang sudah dipilih?
                        </p>
                        <table class="table table-borderless p-0">
                            <tr><th>Ketua</th><td style="width: 5px">:</td><td id="val-ketua"></td></tr>
                            <tr><th>Sekretaris</th><td>:</td><td id="val-sekretaris"></td></tr>
                            <tr><th>Bendahara</th><td>:</td><td id="val-bendahara"></td></tr>
                            <tr><th>Koordinator</th><td>:</td><td id="val-koordinator"></td></tr>
                            <tr><th>Anggota I</th><td>:</td><td id="val-anggota-i"></td></tr>
                            <tr><th>Anggota II</th><td>:</td><td id="val-anggota-ii"></td></tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" form="form-absen" class="btn btn-primary">Proses Pemilihan</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Keluar</button>
                    </div>
                    </div>
                </div>
            </div>

            <!-- partial:../../partials/_footer.html -->
            <footer class="footer d-flex flex-column flex-md-row align-items-center justify-content-between">
                <p class="text-muted text-center text-md-left">Copyright © {{ date('Y') }} <a
                        href="https://www.kemenpppa.go.id" target="_blank">KemenPPPA</a>. All rights reserved</p>
            </footer>
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{ asset('assets') }}/vendors/core/core.js"></script>
    <script src="{{ asset('assets') }}/js/jquery-ui.min.js"></script>

    <!-- endinject -->
    <!-- plugin js for this page -->
    <!-- end plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('assets') }}/vendors/feather-icons/feather.min.js"></script>
    <script src="{{ asset('assets') }}/js/template.js"></script>
    <script src="{{ asset('assets') }}/vendors/select2/select2.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/sweetalert2/sweetalert2.min.js"></script>
    {{-- <script src="{{asset('assets')}}/vendors/keith-wood-signature/jquery.signature.js"></script> --}}

    <script type="text/javascript" src="{{ asset('assets') }}/vendors/signature-pad/js/jquery.signature.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets') }}/vendors/signature-pad/js/jquery.ui.touch-punch.min.js">
    </script>


    <!-- endinject -->
    <!-- custom js for this page -->
    <script src="{{ asset('assets') }}/js/file-upload.js"></script>
    <script>
        var signatureid = $('#signatureid').signature({
            syncField: '#1',
            syncFormat: 'PNG'
        });
        $('#clear').click(function(e) {
            e.preventDefault();
            signatureid.signature('clear');
            $("#1").val('');
        });

        var signatureid1 = $('#signatureid1').signature({
            syncField: '#signature641',
            syncFormat: 'PNG'
        });
        $('#clear1').click(function(e) {
            e.preventDefault();
            signatureid1.signature('clear');
            $("#signature641").val('');
        });
        $(document).ready(function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            @if (Session::has('success'))
                Toast.fire({
                    icon: 'success',
                    title: '{{ Session::get('success') }}'
                })
            @endif

            @if (Session::has('error'))
                Toast.fire({
                    icon: 'warning',
                    title: '{{ Session::get('error') }}'
                })
            @endif

            $('#nip_button').on('click', function() {
                $('#voting').hide();
                signatureid1.signature('clear');
                $("#signature641").val('');
                var nip = $('#nip_search').val();
                reset_form()
                $('#loader').show();
                if (nip != '') {
                    $.ajax({
                        url: '{{url("voting-koperasi/get")}}/' + nip + '?tipe=2',
                        type: 'GET',
                        success: function(data) {
                            $('#loader').hide();
                            if (data != '') {
                                if (data.status == 'error') {
                                    Toast.fire({
                                        icon: 'warning',
                                        title: data.message
                                    })
                                    return;
                                }
                                $('#voting').show();
                                $('#instansi_asal').val(
                                    'KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK'
                                );
                                $('#jabatan').val(data.JABATAN);
                                $('#tingkat_jabatan').val(data.PANGKAT);
                                $('#email').val(data.EMAIL);
                                $('#handphone').val(data.HP);

                                $('#nama').val(data.NAMA);
                                $('#tempat_lahir').val(data.TEMPAT_LAHIR);
                                $('#tanggal_lahir').val(data.TGL_LAHIR);
                                $('#jenis_kelamin').val(data.KELAMIN);
                                $('#nik').val(data.NIK);
                                $('#mulai_bekerja').val(data.MULAI_BEKERJA);
                                $('#unit_kerja').val(data.UNIT_KERJA);

                                $('#alamat').val(data.ALAMAT);

                                $('#alamat_kantor').val(
                                    'Jl. Medan Merdeka Barat Nomor 15 Jakarta 10110');
                                $('#no_telepon_kantor').val('(021) 3842638, 3805563');

                            } else {
                                $('#nip_search').val(nip);
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Data Pegawai tidak tersedia atau NIP salah'
                                })
                            }
                        },
                        error: function(error) {
                            console.log(error);
                            // Toast.fire({
                            //     icon: 'error',
                            //     title: 'Absensi gagal, silahkan ulangi'
                            // })
                        }
                    });
                } else {
                    $('#loader').hide();
                    Toast.fire({
                        icon: 'error',
                        title: 'NIP harus diisi'
                    })
                }
            })

            $('#internal').show();
            $('#voting').hide();
            $('#ket').show();
            $('#nama').attr('required', 'required');

            function reset_form() {
                // $('#nip').val(0).trigger('change.select2');
                $('#nama').val('');
                $('#instansi_asal').val('');
                $('#jabatan').val('');
                $('#tingkat_jabatan').val('');
                $('#unit_kerja').val('');
                $('#email').val('');
                $('#handphone').val('');
                $('#jenis_kelamin').val('');
                // $('#nip_search').val('');

                $('#tempat_lahir').val('');
                $('#tanggal_lahir').val('');
                $('#nik').val('');
                $('#mulai_bekerja').val('');
                $('#alamat').val('');

                $('#alamat_kantor').val('');
                $('#no_telepon_kantor').val('');

                $('#status_perkawinan').val('').trigger('change');
                $('#simpanan_pokok').val('').trigger('change');
                $('#simpanan_wajib').val('').trigger('change');
                $('#jenis_simpanan_sukarela').val('').trigger('change');
                $('#simpanan_sukarela').val('');
            }

            $("input[type='text']").on("keypress", function(event) {
                return !/[<>]/i.test(event.key)
            });
        });

        function preview() {
            if (!$('#form-absen')[0].checkValidity()) {
                $('#form-absen')[0].reportValidity();
                return;
            }
            var cekNama = $('#nama').val() === '' || $('#nama').val() === null;

            if (!$('#form-absen')[0].checkValidity() || cekNama) {
                Swal.fire({
                    title: 'Warning',
                    text: 'Anda belum melakukan pencarian NIP Pegawai atau data belum lengkap.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const tipeList = ['ketua', 'sekretaris', 'bendahara', 'koordinator', 'anggota_i', 'anggota_ii'];

            tipeList.forEach(tipe => {
                const selected = document.querySelector(`input[name="${tipe}"]:checked`);
                const nama = selected ? selected.getAttribute('data-nama') : '-';
                const target = document.querySelector(`#val-${tipe.replace('_', '-')}`);
                if (target) {
                    target.textContent = nama;
                }
            });

            $('#previewModal').modal('show');
        }
    </script>

    <!-- end custom js for this page -->
</body>

</html>
