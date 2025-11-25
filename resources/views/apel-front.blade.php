<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kehadiran | {{$agenda->agenda}}</title>
    <!-- core:css -->
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/core/core.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- end plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/select2/select2.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/fonts/feather-font/css/iconfont.css">
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/sweetalert2/sweetalert2.min.css">
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('assets')}}/css/demo_5/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets')}}/images/logo-kpppa.png" />
</head>

<body>
    <div class="main-wrapper">

        <!-- partial:../../partials/_navbar.html -->
        <div class="horizontal-menu">
            <nav class="navbar top-navbar">
                <div class="container">
                    <div class="navbar-content">
                        <a href="#" class="navbar-brand">
                            <img src="{{asset('assets')}}/images/logo-kpppa.png" style="width:50px" />&nbsp;Kehadiran&nbsp;<span>Apel Pagi</span>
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
                                <h5>{{$agenda->judul}}</h5>
                                <h6 class="card-title">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</h6>
                                <form action="{{url('absensi/store')}}" method="post" id="form-absen">
                                    @csrf
                                    <input type="hidden" name="id_agenda" value="{{$agenda->id}}">
                                    <div class="form-group">
                                        <label for="exampleInputText1">NIP/ID Pegawai</label>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <input type="number" class="form-control" name="nip" id="nip_search" placeholder="Ketik NIP Pegawai" required>
                                                </div>
                                            </div><!-- Col -->
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary" id="nip_button">Cari</button>
                                                </div>
                                            </div><!-- Col -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputText1">Nama</label>
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="" readonly required>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputNumber1">Instansi Asal</label>
                                        <input type="text" class="form-control" id="instansi_asal" name="instansi_asal" readonly required>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword3">Jabatan</label>
                                        <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="" readonly required>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputDisabled1">Tingkat Jabatan Pegawai</label>
                                        <input type="text" class="form-control" id="tingkat_jabatan" name="tingkat_jabatan" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPlaceholder">Unit Kerja</label>
                                        <input type="text" class="form-control" id="unit_kerja" name="unit_kerja"
                                            placeholder="" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputReadonly">Jenis Kelamin</label>
                                        <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputReadonly">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputReadonly">Nomor Handphone</label>
                                        <input type="number" class="form-control" id="handphone" name="handphone" readonly>
                                    </div>

                                    <button class="btn btn-primary" type="button" id="btnSimpan">Kirim</button>
                                    <a href="{{url('')}}" class="btn btn-outline-primary">Kembali</a>
                                    <p style="margin-top: 10px">*Apabila ada data yang belum lengkap, anda dapat menghubungi administrator aplikasi SIMPEG KemenPPPA</p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- partial:../../partials/_footer.html -->
            <footer class="footer d-flex flex-column flex-md-row align-items-center justify-content-between">
                <p class="text-muted text-center text-md-left">Copyright © {{date('Y')}} <a href="https://www.kemenpppa.go.id"
                        target="_blank">KemenPPPA</a>. All rights reserved</p>
            </footer>
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{asset('assets')}}/vendors/core/core.js"></script>
    
    <!-- endinject -->
    <!-- plugin js for this page -->
    <!-- end plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('assets')}}/vendors/feather-icons/feather.min.js"></script>
    <script src="{{asset('assets')}}/js/template.js"></script>
    <script src="{{asset('assets')}}/vendors/select2/select2.min.js"></script>
    <script src="{{asset('assets')}}/vendors/sweetalert2/sweetalert2.min.js"></script>
    <!-- endinject -->
    <!-- custom js for this page -->
    <script src="{{asset('assets')}}/js/file-upload.js"></script>
    <script src="{{asset('assets')}}/js/select2.js"></script>
    <script>
        $(document).ready(function () {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            @if (Session:: has('success'))
                Toast.fire({
                    icon: 'success',
                    title: '{{ Session::get("success") }}'
                })
            @endif

            @if (Session:: has('error'))
                Toast.fire({
                    icon: 'warning',
                    title: '{{ Session::get("error") }}'
                })
            @endif

            $('#nip_button').on('click', function () {
                var nip = $('#nip_search').val();
                if (nip != '') {
                    $.ajax({
                        url: '{{url("absensi/get")}}/' + nip,
                        type: 'GET',
                        success: function (data) {
                            if(data != ''){
                                $('#nama').val(data.NAMA);
                                $('#instansi_asal').val('KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK');
                                $('#jabatan').val(data.JABATAN);
                                $('#tingkat_jabatan').val(data.PANGKAT);
                                $('#unit_kerja').val(data.UNIT_KERJA);
                                $('#email').val(data.EMAIL);
                                $('#handphone').val(data.HP);
                                $('#jenis_kelamin').val(data.KELAMIN);
                            }else{
                                // reset_form();
                                Swal.fire('Data Pegawai tidak tersedia atau NIP salah.', '', 'warning');
                                // Toast.fire({
                                //     icon: 'error',
                                //     title: 'Data Pegawai tidak tersedia atau NIP salah'
                                // })
                            }
                        },
                        error: function (error) {
                            console.log(error);
                            // Toast.fire({
                            //     icon: 'error',
                            //     title: 'Absensi gagal, silahkan ulangi'
                            // })
                        }
                    });
                } else {
                    Swal.fire('NIP harus diisi.', '', 'warning');
                    // Toast.fire({
                    //     icon: 'error',
                    //     title: 'NIP harus diisi'
                    // })
                }
            })
            
            $('#btnSimpan').on('click', function(event) {
                var form = $('#form-absen');
                var reportValidity = form[0].reportValidity();
                if(reportValidity){

                    var aksi = '';
                    var nama = $('#nama').val();
                        
                    if(nama == ''){
                        aksi = '';
                    }else{
                        aksi = 1;
                    }
                    
            
                    if(aksi == 1){
                        Swal.fire({
                            title: 'Presensi Apel Pagi?',
                            text: 'Pastikan data Anda sudah sesuai.',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Ya',
                            cancelButtonText: 'Tidak',
                        }).then((result) => {
                            if (result.value) {
                                form.submit();
                            }
                        })
                    }else{
                        Swal.fire('Silahkan pilih pencarian NIP terlebih dahulu.', '', 'warning');
                    }
                }
            })
        });
    </script>
    
    <!-- end custom js for this page -->
</body>

</html>

