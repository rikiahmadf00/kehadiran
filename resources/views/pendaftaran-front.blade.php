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
                                    <h5>{{$agenda->judul}}</h5>
                                    <h6 class="card-title">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</h6>
                                </div>
                                <form action="{{url('absensi/store')}}" method="POST" id="form-absen">
                                    @csrf
                                    <div class="form-group" style="margin-top: 60px;">
                                        <input type="hidden" class="form-control" value="{{$agenda->agenda}}" placeholder="" readonly required>
                                        <input type="hidden" name="id_agenda" value="{{$agenda->id}}">
                                        <input type="hidden" name="tipe_tempat" value="{{$agenda->tipe_tempat}}">
                                        <input type="hidden" name="peserta" value="INTERNAL">
                                        <input type="hidden" name="tipe" value="3">
                                        <input type="hidden" name="tingkat_jabatan" id=tingkat_jabatan>
                                        <input type="hidden" name="mulai_bekerja" id=mulai_bekerja>
                                        <input type="hidden" name="nik" id=nik>
                                        <input type="hidden" name="unit_kerja" id=unit_kerja>
                                    </div>
                                    <div id="internal">
                                        <div class="form-group">
                                            <label for="exampleInputText1">NIP/ID Pegawai<span class="text-danger">*</span></label>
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
                                        <div class="form-group">
                                            <label for="exampleInputText1">Jika Anda sudah melakukan pendaftaran, silahkan masukan NIP dan klik Unduh.</label>
                                            <div>
                                                <button type="button" class="btn btn-success" id="unduh_pdf">Unduh</button>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputText1">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukan Nama Lengkap" readonly required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputNumber1">Tempat Lahir</label>
                                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Masukan Tempat Lahir" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword3">Tanggal Lahir</label>
                                            <input type="text" class="form-control" id="tanggal_lahir" name="tanggal_lahir" placeholder="Masukan Tanggal Lahir" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Jenis Kelamin</label>
                                            <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" placeholder="Masukan Jenis Kelamin" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="status_perkawinan">Status Perkawinan<span class="text-danger">*</span></label>
                                            <select class="form-control" id="status_perkawinan" name="status_perkawinan" required>
                                                <option value="" disabled selected>Pilih Status Perkawinan</option>
                                                <option value="1">Belum Kawin</option>
                                                <option value="2">Kawin</option>
                                                <option value="3">Cerai</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Alamat</label>
                                            <textarea class="form-control" name="alamat" id="alamat" cols="30" rows="3" placeholder="Masukan Alamat" readonly></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPlaceholder">No. HP/Whatsapp<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="handphone" name="handphone" placeholder="Masukan No. HP/Whatsapp" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPlaceholder">Email<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukan Email" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPlaceholder">Pekerjaan / Jabatan</label>
                                            <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Masukan Pekerjaan / Jabatan" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Instansi / Tempat Kerja</label>
                                            <input type="text" class="form-control" id="instansi_asal" name="instansi_asal" placeholder="Masukan Instansi / Tempat Kerja" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputReadonly">Alamat Kantor</label>
                                            <textarea class="form-control" name="alamat_kantor" id="alamat_kantor" cols="30" rows="3" placeholder="Masukan Alamat Kantor" readonly></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPlaceholder">No. Telepon Kantor</label>
                                            <input type="text" class="form-control" id="no_telepon_kantor" name="no_telepon_kantor" placeholder="Masukan No. Telepon Kantor" readonly>
                                        </div>
                                        {{-- Pilihan inputan simpanan pokok 
                                        tambah unduh PDF
                                        Penyesuaian tombol  unduh PDF
                                        --}}
                                        
                                        <div class="form-group">
                                            <label for="simpanan_pokok">Simpanan Pokok (Disetorkan pada saat pertama mendaftar)<span class="text-danger">*</span></label>
                                            <select class="form-control" id="simpanan_pokok" name="simpanan_pokok" required>
                                                <option value="" disabled selected>Pilih Simpanan Pokok</option>
                                                <option value="250000">Rp. 250.000</option>
                                                <option value="150000">Rp. 150.000</option>
                                                <option value="50000">Rp. 50.000</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="simpanan_wajib">Simpanan Wajib (Disetorkan setiap bulan)<span class="text-danger">*</span></label>
                                            <select class="form-control" id="simpanan_wajib" name="simpanan_wajib" required>
                                                <option value="" disabled selected>Pilih Simpanan Wajib</option>
                                                <option value="50000">Rp. 50.000</option>
                                                <option value="30000">Rp. 30.000</option>
                                                <option value="20000">Rp. 20.000</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="simpanan_sukarela">Simpanan Sukarela (Bisa disetorkan sekali atau setiap bulan)<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" class="form-control" name="simpanan_sukarela" id="simpanan_sukarela" placeholder="Masukan Simpanan Sukarela" required>
                                                <div class="input-group-append">
                                                    <select class="form-control" name="jenis_simpanan_sukarela" id="jenis_simpanan_sukarela" required>
                                                        <option value="" disabled selected>Pilih Simpanan Sukarela</option>
                                                        <option value="sekali">Sekali</option>
                                                        <option value="tiap_bulan">Tiap Bulan</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputDisabled1">Tanda Tangan <span class="text-danger">*</span></label><br>
                                            <div id="signatureid1" class="col-sm-6"></div><br>
                                            <button type="button" id="clear1" class="btn btn-danger btn-xs text-center">Hapus Tanda Tangan</button><br>
                                            <textarea id="signature641" name="ttd" style="display: none" required></textarea>
                                        </div>
                                    </div>
                                    <a href="javascript:;" onclick="preview()" class="btn btn-primary text-white">Preview Data</a>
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
        var signatureid = $('#signatureid').signature({ syncField: '#1', syncFormat: 'PNG' });
        $('#clear').click(function (e) {
            e.preventDefault();
            signatureid.signature('clear');
            $("#1").val('');
        });
        
        var signatureid1 = $('#signatureid1').signature({ syncField: '#signature641', syncFormat: 'PNG' });
        $('#clear1').click(function (e) {
            e.preventDefault();
            signatureid1.signature('clear');
            $("#signature641").val('');
        });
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
                signatureid1.signature('clear');
                $("#signature641").val('');
                var nip = $('#nip_search').val();
                reset_form()
                $('#loader').show();
                if (nip != '') {
                    $.ajax({
                        url: '{{url("absensi/get")}}/' + nip + '?id_agenda={{$agenda->id}}',
                        type: 'GET',
                        success: function (data) {
                            $('#loader').hide();
                            if(data != ''){
                                if(data.status == 'error'){
                                    Toast.fire({
                                        icon: 'warning',
                                        title: data.message
                                    })
                                    return;
                                }
                                $('#instansi_asal').val('KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK');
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

                                $('#alamat_kantor').val('Jl. Medan Merdeka Barat Nomor 15 Jakarta 10110');
                                $('#no_telepon_kantor').val('(021) 3842638, 3805563');

                            }else{
                                $('#nip_search').val(nip);
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Data Pegawai tidak tersedia atau NIP salah'
                                })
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
                    $('#loader').hide();
                    Toast.fire({
                        icon: 'error',
                        title: 'NIP harus diisi'
                    })
                }
            })

            $('#unduh_pdf').on('click', function () {
                $('#loader').show();
                var nip = $('#nip_search').val();
                if(nip == null || nip == ''){
                    Toast.fire({
                        icon: 'error',
                        title: 'NIP harus diisi'
                    })
                    return;
                }
                $.ajax({
                    url: '{{ url("pendaftaran/unduh-pdf") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        nip: nip,
                        id_agenda: '{{ $agenda->id }}'
                    },
                    xhrFields: {
                        responseType: 'blob' // Penting untuk menerima data sebagai Blob
                    },
                    success: function (response) {
                        $('#loader').hide();
                        if(response.status == 'error'){
                            Toast.fire({
                                icon: 'warning',
                                title: response.message
                            })
                            return;
                        }
                        var blob = new Blob([response], { type: 'application/pdf' });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Absensi_' + nip + '.pdf';
                        link.click();
                        window.URL.revokeObjectURL(link.href); // Membersihkan URL objek
                    },
                    error: function (xhr) {
                        $('#loader').hide();
                        Toast.fire({
                            text: 'Maaf data tidak ditemukan, silahkan coba lagi.',
                            icon: 'warning',
                        });
                    }
                });
            })

            $('#internal').show();
            $('#ket').show();
            $('#nama').attr('required', 'required');

            function reset_form(){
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
                $('#simpanan_sukarela').val('');
                $('#jenis_simpanan_sukarela').val('').trigger('change');

                // $('#bank').val('');
                $('#rekening').val('');
                // $('#bank_eks').val('');
                $('#rekening_eks').val('');
                
                signatureid1.signature('clear');
                $("#signature641").val('');
            }

            $("input[type='text']").on("keypress", function (event) {
                return !/[<>]/i.test(event.key)
            });
        });
        
        function preview(){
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
            $.ajax({
                url: '{{ url("absensi/preview") }}',
                type: 'POST',
                data: $('#form-absen').serialize(),
                xhrFields: {
                    responseType: 'blob' // Penting untuk menerima data sebagai Blob
                },
                success: function (response) {
                    var pdfUrl = URL.createObjectURL(response);

                    var modalHtml = `
                        <div id="pdfModal" class="modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0, 0, 0, 0.8);">
                            <div class="modal-dialog modal-lg" role="document" style="max-width: 80%; margin: 5% auto;">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Preview PDF</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="document.getElementById('pdfModal').remove();">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" style="height: 70vh; overflow: hidden;">
                                        <iframe src="${pdfUrl}" style="width: 100%; height: 100%; border: none;"></iframe>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" form="form-absen" class="btn btn-primary">Proses Pendaftaran</button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="document.getElementById('pdfModal').remove();">Batal</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.body.insertAdjacentHTML('beforeend', modalHtml);

                    // Pastikan untuk membersihkan URL objek setelah modal ditutup (opsional)
                    $('#pdfModal').on('hidden.bs.modal', function () {
                        URL.revokeObjectURL(pdfUrl);
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Terjadi kesalahan saat memuat pratinjau PDF.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

    </script>

    <!-- end custom js for this page -->
</body>

</html>

