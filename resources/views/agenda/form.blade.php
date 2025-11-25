@extends('layouts.app')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.min.css">
@endpush
@push('js')
    <script src="{{ asset('assets') }}/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/moment/moment.min.js"></script>
    <script src="{{ asset('assets') }}/vendors/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.js"></script>

    <script>
        $(function() {
            'use strict';

            if ($('#datePickerExample').length) {
                var date = new Date();
                var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                $('#datePickerExample').datepicker({
                    format: "dd-mm-yyyy",
                    todayHighlight: true,
                    autoclose: true
                });
                @if(!@$result)
                $('#datePickerExample').datepicker('setDate', today);
                @endif
            }

            $('#datetimepickerExample').datetimepicker({
                defaultDate: new Date(),
                format: 'HH:mm',
                
            });

            $('#datetimepickerExample2').datetimepicker({
                defaultDate: new Date(),
                format: 'HH:mm',
            });

            $('#datetimeKonfirmasi').datetimepicker({
                defaultDate: new Date(),
                format: 'DD-MM-YYYY HH:mm',
                
            });

            $('#datetimeKonfirmasi2').datetimepicker({
                defaultDate: new Date(),
                format: 'DD-MM-YYYY HH:mm',
            });
        });
    </script>
@endpush
@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Agenda</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">{{@$result ? 'Ubah' : 'Tambah'}} Data Agenda</h6>
                    <form class="forms-sample" method="post" action="{{ @$result ? url('agenda/'.$result->id) : url('agenda') }}">
                        @csrf
                        @if(@$result)
                        @method('PUT')
                        @endif
                        <div class="form-group">
                            <label for="exampleInputUsername1">Agenda <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="exampleInputUsername1" name="agenda" autocomplete="off" placeholder="Masukan Agenda" value="{{@$result->agenda}}" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputUsername1">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="exampleInputUsername1" name="judul" autocomplete="off" placeholder="Masukan Judul" value="{{@$result->judul}}" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="" cols="30" rows="10" laceholder="Masukan Deskripsi">{{@$result->deskripsi}}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tempat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="exampleInputEmail1" name="tempat" placeholder="Masukan Tempat" value="{{@$result->tempat}}"  required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Pelaksana <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="exampleInputEmail1" name="pelaksana" placeholder="Masukan Pelaksana" value="{{@$result->pelaksana}}"  required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tanggal Agenda <span class="text-danger">*</span></label>
                            <div class="input-group date datepicker" id="datePickerExample">
                                <input type="text" class="form-control" name="tanggal" value="{{date('d-m-Y',strtotime(@$result->tanggal))}}"  required><span class="input-group-addon"><i data-feather="calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Jam Mulai Aegnda <span class="text-danger">*</span></label>
                            <div class="input-group date timepicker" id="datetimepickerExample" data-target-input="nearest">
                                <input type="text" name="jam_mulai" class="form-control datetimepicker-input"
                                    data-target="#datetimepickerExample" value="{{@$result ? date('H:i',strtotime(@$result->jam_mulai)) : date('H:i')}}" required/>
                                <div class="input-group-append" data-target="#datetimepickerExample"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i data-feather="clock"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Jam selesai Agenda <span class="text-danger">*</span></label>
                            <div class="input-group date timepicker" id="datetimepickerExample2" data-target-input="nearest">
                                <input type="text" name="jam_selesai" class="form-control datetimepicker-input"
                                    data-target="#datetimepickerExample2" value="{{@$result ? date('H:i',strtotime(@$result->jam_selesai)) : date('H:i')}}" required />
                                <div class="input-group-append" data-target="#datetimepickerExample2" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i data-feather="clock"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Nomor Rekening<span class="text-danger">*</span></label>
                            <select name="tipe_tempat" id="" required>
                                <option value="">Tampilkan Nomor Rekening</option>
                                <option value="2" {{@$result->tipe_tempat == '2' ? 'selected' : ''}}>Ya</option>
                                <option value="1" {{@$result->tipe_tempat == '1' ? 'selected' : ''}}>Tidak</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nik">NIK <em>(Opsional)</em></label>
                            <select name="nik" id="">
                                <option value="">Tampilkan NIK</option>
                                <option value="2" {{@$result->nik == '2' ? 'selected' : ''}}>Ya</option>
                                <option value="1" {{@$result->nik == '1' ? 'selected' : ''}}>Tidak</option>
                            </select>
                        </div>
                        
                        {{-- <div class="form-group">
                            <label for="exampleInputEmail1">Tanggal Konfirmasi Mulai <span class="text-danger">*</span></label>
                            <div class="input-group date timepicker" id="datetimeKonfirmasi" data-target-input="nearest">
                                <input type="text" name="tgl_konfirmasi_mulai" class="form-control datetimepicker-input"
                                    data-target="#datetimeKonfirmasi" value="{{@$result ? date('d-m-Y H:i',strtotime(@$result->tgl_konfirmasi_mulai)) : date('d-m-Y H:i')}}" required/>
                                <div class="input-group-append" data-target="#datetimeKonfirmasi"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i data-feather="clock"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tanggal Konfirmasi Selesai <span class="text-danger">*</span></label>
                            <div class="input-group date timepicker" id="datetimeKonfirmasi2" data-target-input="nearest">
                                <input type="text" name="tgl_konfirmasi_selesai" class="form-control datetimepicker-input"
                                    data-target="#datetimeKonfirmasi2" value="{{@$result ? date('d-m-Y H:i',strtotime(@$result->tgl_konfirmasi_selesai)) : date('d-m-Y H:i')}}" required />
                                <div class="input-group-append" data-target="#datetimeKonfirmasi2" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i data-feather="clock"></i></div>
                                </div>
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label for="exampleInputPassword1">Tipe <span class="text-danger">*</span></label>
                            <select name="tipe" id="" required>
                                <option value="">Pilih Tipe</option>
                                <option value="1" {{@$result->tipe == '1' ? 'selected' : ''}}>Apel Pagi</option>
                                <option value="2" {{@$result->tipe == '2' ? 'selected' : ''}}>Agenda Kegiatan</option>
                                <option value="3" {{@$result->tipe == '3' ? 'selected' : ''}}>Pendaftaran Organisasi</option>
                                <option value="4" {{@$result->tipe == '4' ? 'selected' : ''}}>Bimtek</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Status <span class="text-danger">*</span></label>
                            <select name="status" id="" required>
                                <option value="">Pilih Status</option>
                                <option value="1" {{@$result->status == '1' ? 'selected' : ''}}>Aktif</option>
                                <option value="2" {{@$result->status == '2' ? 'selected' : ''}}>Tidak Aktif</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="{{ url('agenda') }}" class="btn btn-light">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
