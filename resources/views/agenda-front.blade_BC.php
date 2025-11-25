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

    <link rel="stylesheet" type="text/css" href="{{asset('assets')}}/vendors/signature-pad/css/jquery.signature.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets')}}/images/logo-kpppa.png" />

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

        .title{
            text-transform: uppercase;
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
                        <a href="{{url('/')}}" class="navbar-brand">
                            <img src="{{asset('assets')}}/images/logo-kpppa.png" style="width:50px" />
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
                                    <h5>DAFTAR HADIR AGENDA KEGIATAN</h5>
                                    <h5 class="title">{{$agenda->judul}}</h5>
                                    <h6>KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</h6>
                                </div>
                                <form action="{{url('absensi/store')}}" method="post" id="form-kehadiran">
                                    @csrf
                                    <div class="form-group" style="margin-top: 60px;">
                                        <label for="exampleInputText1">Agenda</label>
                                        <input type="text" class="form-control" value="{{$agenda->agenda}}" placeholder="" readonly required>
                                        <input type="hidden" name="id_agenda" value="{{$agenda->id}}">
                                        <input type="hidden" name="tipe_tempat" value="{{$agenda->tipe_tempat}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputText1">Peserta</label>
                                        <div class="form-group">
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class="form-check-input" name="peserta" id="optionsRadios" value="INTERNAL" required>
                                                    Internal KemenPPPA
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class="form-check-input" name="peserta" id="optionsRadios1" value="EKSTERNAL" required>
                                                    Eksternal
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="internal">
                                        
                                        <div class="form-group">
                                            <label for="exampleInputText1">NIP</label>
                                            <!--<br>-->
                                            <!--note: Jika  NIP/Nama Anda tidak terdaftar, silahkan melakukan konfirmasi kehadiran terlebih dahulu.-->
                                            <select name="nip" id="nip_id" class="select2">
                                                <option value="">Cari dan Pilih NIP</option>
                                                @foreach($pegawai as $peg)
                                                <option value="{{$peg->nip}}">{{$peg->nip}} - {{$peg->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputText1">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder=""
                                                readonly required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputNumber1">Instansi Asal</label>
                                            <input type="text" class="form-control" id="instansi_asal" name="instansi_asal"
                                                readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword3">Jabatan</label>
                                            <input type="text" class="form-control" id="jabatan" name="jabatan"
                                                placeholder="" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Tingkat Jabatan Pegawai</label>
                                            <input type="text" class="form-control" id="tingkat_jabatan"
                                                name="tingkat_jabatan" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPlaceholder">Unit Kerja</label>
                                            <input type="text" class="form-control" id="unit_kerja" name="unit_kerja"
                                                placeholder="" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Jenis Kelamin</label>
                                            <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin"
                                                readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Nomor Handphone</label>
                                            <input type="number" class="form-control" id="handphone" name="handphone"
                                                readonly>
                                        </div>
                                        @if($agenda->tipe_tempat == 2)
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Bank</label>
                                            <select name="bank" id="bank" required>
                                                {{-- <option value="">Pilih Bank</option> --}}
                                                @foreach($bank as $val_bank)
                                                <option value="{{$val_bank->nama}}">{{$val_bank->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Nomor Rekening</label>
                                            <input type="number" class="form-control" name="rekening" id="rekening" required>
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Tanda Tangan <span class="text-danger">*</span></label><br>
                                            <div id="signatureid1" class="col-sm-6"></div><br>
                                            <button type="button" id="clear1" class="btn btn-danger btn-xs text-center">Hapus Tanda Tangan</button><br>
                                            <textarea id="signature641" name="ttd" style="display: none" required></textarea>
                                        </div>
                                    </div>

                                    <div id="eksternal">
                                        <div class="form-group">
                                            <label for="exampleInputText1">Nama <span class="text-danger">*</span></label>
                                            <!--<br>-->
                                            <!--note: Jika Nama Anda tidak terdaftar, silahkan melakukan konfirmasi kehadiran terlebih dahulu.-->
                                            <select name="nama_eks" id="nama_eks" class="select2">
                                                <option value="">Cari dan Pilih Nama</option>
                                                @foreach($pegawai_eks as $peg)
                                                <option value="{{$peg->nama}}">{{$peg->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword3">Jabatan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="jabatan_eks" id="jabatan_eks" placeholder="Jabatan" >
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Asal Instansi/Lembaga <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="instansi_asal_eks" id="instansi_asal_eks" placeholder="Asal Instansi Kementerian/Lembaga">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="jenis_kelamin_eks" id="jenis_kelamin_eks" placeholder="Jenis Kelamin">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" name="email_eks" id="email_eks" placeholder="Email">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">No Handphone <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="handphone_eks" id="handphone_eks" placeholder="Handphone">
                                        </div>
                                        @if($agenda->tipe_tempat == 2)
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Bank</label>
                                            <select name="bank_eks" id="bank_eks" required>
                                                {{-- <option value="">Pilih Bank</option> --}}
                                                @foreach($bank as $val_bank)
                                                <option value="{{$val_bank->nama}}">{{$val_bank->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Nomor Rekening</label>
                                            <input type="number" class="form-control" name="rekening_eks" id="rekening_eks" required>
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Tanda Tangan <span class="text-danger">*</span></label><br>
                                            <div id="signatureid" class="col-sm-6"></div><br>
                                            <button type="button" id="clear" class="btn btn-danger btn-xs text-center">Hapus Tanda Tangan</button><br>
                                            <textarea id="signature64" name="ttd_eks" style="display: none" required></textarea>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" type="button" id="btnKirim">Kirim</button>
                                    <a href="{{url('/')}}" class="btn btn-outline-primary">Kembali</a>
                                    <p style="margin-top: 10px" id="ket">*Apabila ada data yang belum lengkap, anda dapat
                                        menghubungi administrator aplikasi SIMPEG KemenPPPA</p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- partial:../../partials/_footer.html -->
            <footer class="footer d-flex flex-column flex-md-row align-items-center justify-content-between">
                <p class="text-muted text-center text-md-left">Copyright © {{date('Y')}} <a
                        href="https://www.kemenpppa.go.id" target="_blank">KemenPPPA</a>. All rights reserved</p>
            </footer>
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{asset('assets')}}/vendors/core/core.js"></script>
    <script src="{{asset('assets')}}/js/jquery-ui.min.js"></script>

    <!-- endinject -->
    <!-- plugin js for this page -->
    <!-- end plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('assets')}}/vendors/feather-icons/feather.min.js"></script>
    <script src="{{asset('assets')}}/js/template.js"></script>
    <script src="{{asset('assets')}}/vendors/select2/select2.min.js"></script>
    <script src="{{asset('assets')}}/vendors/sweetalert2/sweetalert2.min.js"></script>
    {{-- <script src="{{asset('assets')}}/vendors/keith-wood-signature/jquery.signature.js"></script> --}}

    <script type="text/javascript" src="{{asset('assets')}}/vendors/signature-pad/js/jquery.signature.min.js"></script>
    <script type="text/javascript" src="{{asset('assets')}}/vendors/signature-pad/js/jquery.ui.touch-punch.min.js"></script>


    <!-- endinject -->
    <!-- custom js for this page -->
    <script src="{{asset('assets')}}/js/file-upload.js"></script>
    <script>
        var signatureid = $('#signatureid').signature({ syncField: '#signature64', syncFormat: 'PNG' });
            $('#clear').click(function (e) {
                e.preventDefault();
                signatureid.signature('clear');
                $("#signature64").val('');
            });
            
            var signatureid1 = $('#signatureid1').signature({ syncField: '#signature641', syncFormat: 'PNG' });
            $('#clear1').click(function (e) {
                e.preventDefault();
                signatureid1.signature('clear');
                $("#signature641").val('');
            });
        $(document).ready(function () {
            $('.select2').select2();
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

            $('#nip_id').on('change', function () {
                var nip = $(this).val();
                if (nip != '') {
                    $.ajax({
                        url: '{{url("konfirmasi-kehadiran/get")}}/' + nip,
                        type: 'GET',
                        success: function (data) {
                            if(data != ''){
                                $('#nama').val(data.nama);
                                $('#instansi_asal').val(data.instansi_asal);
                                $('#jabatan').val(data.jabatan);
                                $('#tingkat_jabatan').val(data.tingkat_jabatan);
                                $('#unit_kerja').val(data.unit_kerja);
                                $('#email').val(data.email);
                                $('#handphone').val(data.handphone);
                                $('#jenis_kelamin').val(data.jenis_kelamin);
                            }else{
                                reset_form();
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Data Pegawai tidak tersedia atau NIP salah'
                                })
                            }
                        },
                        error: function (error) {
                            console.log(error);
                            reset_form();
                            // Toast.fire({
                            //     icon: 'error',
                            //     title: 'Absensi gagal, silahkan ulangi'
                            // })
                        }
                    });
                } else {
                    reset_form();
                    // Toast.fire({
                    //     icon: 'error',
                    //     title: 'NIP harus diisi'
                    // })
                }
            })

            $('#nama_eks').on('change', function () {
                var nama = $(this).val();
                if (nama != '') {
                    $.ajax({
                        url: '{{url("konfirmasi-kehadiran/get")}}/' + nama,
                        type: 'GET',
                        success: function (data) {
                            if(data != ''){
                                $('#nama_eks').val(data.nama);
                                $('#instansi_asal_eks').val(data.instansi_asal);
                                $('#jabatan_eks').val(data.jabatan);
                                $('#email_eks').val(data.email);
                                $('#handphone_eks').val(data.handphone);
                                $('#jenis_kelamin_eks').val(data.jenis_kelamin);
                            }else{
                                reset_form();
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Data Pegawai tidak tersedia atau NIP salah'
                                })
                            }
                        },
                        error: function (error) {
                            console.log(error);
                            reset_form();
                            // Toast.fire({
                            //     icon: 'error',
                            //     title: 'Absensi gagal, silahkan ulangi'
                            // })
                        }
                    });
                } else {
                    reset_form();
                    // Toast.fire({
                    //     icon: 'error',
                    //     title: 'NIP harus diisi'
                    // })
                }
            })

            $('#internal').hide();
            $('#eksternal').hide();
            $('#ket').hide();

            $('input[type=radio][name=peserta]').change(function () {
                reset_form()
                if (this.value == 'INTERNAL') {
                    $('#internal').show();
                    $('#ket').show();
                    $('#eksternal').hide();

                    $('#signature641').attr('required', 'required');
                    $('#signature64').removeAttr('required');

                    $('#nip').attr('required', 'required');
                    
                    $('#nama_eks').removeAttr('required');
                    $('#jabatan_eks').removeAttr('required');
                    $('#instansi_eks').removeAttr('required');

                    $('#bank').attr('required', 'required');
                    $('#bank_eks').removeAttr('required');
                    $('#rekening').attr('required', 'required');
                    $('#rekening_eks').removeAttr('required');
                }
                else if (this.value == 'EKSTERNAL') {
                    $('#internal').hide()
                    $('#ket').hide()
                    $('#eksternal').show()

                    $('#signature641').removeAttr('required');
                    $('#signature64').attr('required', 'required');

                    $('#nip').removeAttr('required');
                    
                    $('#nama_eks').attr('required', 'required');
                    $('#jabatan_eks').attr('required', 'required');
                    $('#instansi_eks').attr('required', 'required');

                    $('#bank').removeAttr('required');
                    $('#bank_eks').attr('required', 'required');
                    $('#rekening').removeAttr('required');
                    $('#rekening_eks').attr('required', 'required');
                }
            })

            function reset_form(){
                $('#nip').val(0).trigger('change.select2');
                $('#nama').val('');
                $('#instansi_asal').val('');
                $('#jabatan').val('');
                $('#tingkat_jabatan').val('');
                $('#unit_kerja').val('');
                $('#email').val('');
                $('#handphone').val('');
                $('#jenis_kelamin').val('');
                $('#nip_search').val('');

                $('#nama_eks').val('');
                $('#jabatan_eks').val('');
                $('#instansi_eks').val('');

                // $('#bank').val('');
                $('#rekening').val('');
                // $('#bank_eks').val('');
                $('#rekening_eks').val('');
                
                signatureid.signature('clear');
                $("#signature64").val('');
            }

            $("input[type='text']").on("keypress", function (event) {
                return !/[<>]/i.test(event.key)
            });

            $('#btnKirim').on('click', function(event) {
                var form = $('#form-kehadiran');
                var reportValidity = form[0].reportValidity();
                if(reportValidity){
                    var peserta = $("input[name='peserta']:checked").val();

                    var aksi = '';
                    if(peserta == 'INTERNAL'){
                        var nip = $('#nip').val();
                        var nama = $('#nama').val();
                        
                        if(nip == '' || nama == ''){
                            aksi = '';
                        }else{
                            aksi = 1;
                        }
                    }else if(peserta == 'EKSTERNAL'){
                        var nama_eks        = $('#nama_eks').val();
                        var jabatan_eks     = $('#jabatan_eks').val();
                        var instansi_eks    = $('#instansi_eks').val();
                        var email_eks       = $('#email_eks').val();
                        var handphone_eks   = $('#handphone_eks').val();
                        if(nama_eks == '' || jabatan_eks == '' || instansi_eks == '' || email_eks == '' || handphone_eks == ''){
                            aksi = '';
                        }else{
                            aksi = 1;
                        }
                        
                    }
            
                    if(aksi == 1){
                        Swal.fire({
                            title: 'Lanjutkan Presensi Kehadiran?',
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
                        Swal.fire('Maaf data belum lengkap', '', 'warning');
                    }
                }
            })
        });

    </script>

    <!-- end custom js for this page -->
</body>

</html>
