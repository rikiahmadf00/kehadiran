<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kehadiran | Pemilihan Kandidat Kepengurusan Koperasi</title>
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
                                    <h5>PEMILIHAN KANDIDAT KEPENGURUSAN KOPERASI</h5>
                                    <h6 class="card-title">KEMENTERIAN PEMBERDAYAAN PEREMPUAN DAN PERLINDUNGAN ANAK</h6>
                                </div>
                                <form action="{{url('voting-koperasi/kandidat/store')}}" method="POST" id="form-absen">
                                    @csrf
                                    <div id="internal">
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
                                                <h5>Pemilihan Kandidat Kepengurusan dan Pengawas Koperasi</h5>
                                            </div>
                                            <div class="form-row mb-4">
                                                <div class="col-md-6">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="text-center mb-3">
                                                                <h5>Kandidat Kepengurusan</h5>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nama">Ketua Koperasi</label>
                                                                <select name="ketua" class="select2 w-100" id="ketua" required>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="sekretaris">Sekretaris Koperasi</label>
                                                                <select name="sekretaris" class="select2 w-100" id="sekretaris" required>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="bendahara">Bendahara Koperasi</label>
                                                                <select name="bendahara" class="select2 w-100" id="bendahara" required>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="text-center mb-3">
                                                                <h5>Kandidat Pengawas Koperasi</h5>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nama">Koordinator Pengawas</label>
                                                                <select name="koordinator" class="select2 w-100" id="koordinator" required>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nama">Anggota I Pengawas</label>
                                                                <select name="anggota_i" class="select2 w-100" id="anggota_i" required>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nama">Anggota II Pengawas</label>
                                                                <select name="anggota_ii" class="select2 w-100" id="anggota_ii" required>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                        <button type="submit" form="form-absen" class="btn btn-primary">Proses Pemilihan</button>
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
        function getSelect2Options(url, idField = 'id', textField = 'text', extraData = () => ({})) {
            return {
                placeholder: 'Silakan pilih',
                allowClear: true,
                ajax: {
                    url: url,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            ...extraData()
                        };
                    },
                    processResults: function (result) {
                        return {
                            results: result.data.map(function (item) {
                                return {
                                    id: item[idField],
                                    text: item[textField]
                                };
                            })
                        };
                    },
                    cache: true
                }
            };
        }
        function getExcludedValues(currentId) {
            const allIds = ['#ketua', '#sekretaris', '#bendahara', '#koordinator', '#anggota_i', '#anggota_ii'];
            return allIds
                .filter(id => id !== currentId)
                .map(id => $(id).val())
                .filter(Boolean);
        }
        $(document).ready(function () {
            $('.select2').select2();
            $('#ketua').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#ketua') };
            }));
            $('#sekretaris').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#sekretaris') };
            }));
            $('#bendahara').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#bendahara') };
            }));
            $('#koordinator').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#koordinator') };
            }));
            $('#anggota_i').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#anggota_i') };
            }));
            $('#anggota_ii').select2(getSelect2Options('{{ url("voting-koperasi/get-kandidat") }}', 'nip', 'nama', function () {
                return { exclude: getExcludedValues('#anggota_ii') };
            }));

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
                $('#voting').hide();
                var nip = $('#nip_search').val();
                reset_form()
                $('#loader').show();
                if (nip != '') {
                    $.ajax({
                        url: '{{url("voting-koperasi/get")}}/' + nip + '?tipe=1',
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
                                $('#voting').show();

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

            $('#ket').show();
            $('#voting').hide();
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
                $('#jenis_simpanan_sukarela').val('').trigger('change');
                $('#simpanan_sukarela').val('');
                
                const selectIds = ['#ketua', '#sekretaris', '#bendahara', '#koordinator', '#anggota_i', '#anggota_ii'];
                selectIds.forEach(function(id) {
                    $(id).val(null).trigger('change');
                });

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

            const ketua = $('#ketua').select2('data')[0]?.text || '-';
            const sekretaris = $('#sekretaris').select2('data')[0]?.text || '-';
            const bendahara = $('#bendahara').select2('data')[0]?.text || '-';
            const koordinator = $('#koordinator').select2('data')[0]?.text || '-';
            const anggotaI = $('#anggota_i').select2('data')[0]?.text || '-';
            const anggotaII = $('#anggota_ii').select2('data')[0]?.text || '-';

            // Tampilkan ke dalam modal
            $('#val-ketua').text(ketua);
            $('#val-sekretaris').text(sekretaris);
            $('#val-bendahara').text(bendahara);
            $('#val-koordinator').text(koordinator);
            $('#val-anggota-i').text(anggotaI);
            $('#val-anggota-ii').text(anggotaII);

            // Tampilkan modal
            $('#previewModal').modal('show');
        }

    </script>

    <!-- end custom js for this page -->
</body>

</html>

