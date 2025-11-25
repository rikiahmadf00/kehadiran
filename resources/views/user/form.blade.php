@extends('layouts.app')
@push('css')
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/select2/select2.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/vendors/jquery-ui/jquery-ui.css">
  
@endpush
@push('js')
    <script src="{{asset('assets')}}/vendors/select2/select2.min.js"></script>
    <script src="{{asset('assets')}}/vendors/jquery-ui/jquery-ui.js"></script>
@endpush
@push('script')
    <script>
        
        $(function() {
            // Initialize Select2
            $('#id_pegawai').select2();
            $.ajax({ // Ambil Data Pegawai dari DB simpeg
                url: '{{url("user/get/option")}}/',
                type: 'GET',
                success: function (data) {
                    $('#id_pegawai').html(data);
                },
                error: function (error) {
                    console.log(error);
                }
            });
            
            $( "#name_search" ).autocomplete({
                source: "{{url('user/get/autocomplete')}}",
                minLength: 3,
            	select: function(event, ui) {
            	    $('#name_search').val(ui.item.value);
            	    $('#username').val(ui.item.username);
            	    cari_nama(ui.item.value)
            	}
        	});

            //ambil data ketika pegawai dipilih
            $('#id_pegawai').change(function(){
                var nama = $(this).val();
                // var nama = 'DST Riki';
                $.ajax({
                    url: '{{url("user/get-data")}}/' + nama,
                    type: 'GET',
                    success: function (data) {
                        if(data != ''){
                            $('#name').val(data.NAMA);
                            $('#nip').val(data.NIP);
                            $('#email').val(data.EMAIL);
                            $('#jabatan').val(data.JABATAN);
                            $('#unit_kerja').val(data.UNIT_KERJA);
                        }else{
                            Swal.fire({
                                icon: 'warning',
                                title: 'Data Pegawai tidak tersedia atau NAMA salah'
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
            });
            
            function cari_nama(nama){
                $('#name').val('');
                $('#nip').val('');
                $('#email').val('');
                $('#jabatan').val('');
                $.ajax({
                    url: '{{url("user/get-data")}}/' + nama,
                    type: 'GET',
                    success: function (data) {
                        if(data != 'error'){
                            $('#name').val(data.NAMA);
                            $('#nip').val(data.NIP);
                            $('#email').val(data.EMAIL);
                            $('#jabatan').val(data.JABATAN);
                            $('#unit_kerja').val(data.UNIT_KERJA);
                        }else{
                            Swal.fire({
                                icon: 'warning',
                                title: 'Data tidak di temukan.',
                                text: 'Data tidak tersedia pada Database SIMPEG, Silahkan diisi Manual.'
                            })
                        }
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            };
        });
    </script>
@endpush
@section('content')
<nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/home')}}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data User</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">{{@$result ? 'Ubah' : 'Tambah'}} Data User</h6>
                    <form class="forms-sample" method="post" action="{{ @$result ? url('user/'.$result->id) : url('user') }}">
                        @csrf
                        @if(@$result)
                        @method('PUT')
                        @endif
                        <div class="form-group">
                            *Silahkan cari dan pilih nama untuk mendapatkan username LDAP<br>
                            <label for="name">Cari Nama Pegawai<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name_search" autocomplete="off" placeholder="Cari Nama Pegawai">
                        </div>
                        <div class="form-group">
                            <label for="username">Username (SSO) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" autocomplete="off" placeholder="Username" value="{{old('username', @$result->username)}}" required readonly>
                            @error('username')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="name">Nama Pegawai<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" autocomplete="off" placeholder="Masukan Nama" value="{{old('name',@$result->name)}}" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" autocomplete="off" placeholder="Masukan Email" value="{{old('email',@$result->email)}}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="jabatan">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" autocomplete="off" placeholder="Masukan Jabatan" value="{{old('jabatan',@$result->jabatan)}}" required>
                            @error('jabatan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="unit_kerja">Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('unit_kerja') is-invalid @enderror" id="unit_kerja" name="unit_kerja" autocomplete="off" placeholder="Masukan Unit Kerja" value="{{old('unit_kerja',@$result->unit_kerja)}}" required>
                            @error('unit_kerja')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="level">Role<span class="text-danger">*</span></label>
                            <select name="level" id="" required>
                                <option value="">Pilih Level</option>
                                <option value="ADMIN" {{old('level',@$result->level) == 'ADMIN' ? 'selected' : ''}}>ADMIN</option>
                                <option value="PEGAWAI" {{old('level',@$result->level) == 'PEGAWAI' ? 'selected' : ''}}>PEGAWAI</option>
                            </select>
                            @error('level')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="" required>
                                <option value="">Pilih Status</option>
                                <option value="1" {{old('status', @$result->status) == '1' ? 'selected' : ''}}>Aktif</option>
                                <option value="2" {{old('status', @$result->status) == '2' ? 'selected' : ''}}>Tidak Aktif</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- <div class="form-group">
                            <label for="password">Password<span class="text-danger">{{@$result ? '' : '*'}}</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" autocomplete="off" placeholder="Password" name="password" {{@$result ? '' : 'required'}}>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirm">Konfirmasi Password<span class="text-danger">{{@$result ? '' : '*'}}</span></label>
                            <input type="password" class="form-control" id="password_confirm" autocomplete="off" placeholder="Konfirmasi Password" name="password_confirmation" {{@$result ? '' : 'required'}}>
                        </div> --}}
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="{{ url('user') }}" class="btn btn-light">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection