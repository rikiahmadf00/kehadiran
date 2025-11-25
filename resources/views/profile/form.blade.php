@extends('layouts.app')
@push('js')
    <script>
        @if (Session::has('success'))
        Toast.fire({
            icon: 'success',
            title: '{{ Session::get("success") }}'
        })
        @endif
    </script>
@endpush
@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/home')}}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profile</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data Profile</h6>
                    <form class="forms-sample" action="{{ url('profile/'.$result->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="exampleInputUsername1">Nama Lengkap<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="exampleInputUsername1" autocomplete="off" placeholder="Nama Lengkap" name="name" required value="{{ old('name',@$result->name) }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="exampleInputusername1">Username<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="exampleInputusername1" placeholder="username" name="username" required value="{{ old('username',@$result->username) }}" readonly>
                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Email<span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1" placeholder="Email" name="email" required value="{{ old('email',@$result->email) }}">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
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
                        **Untuk merubah username silahkan menghubungi ADMIN
                        **Untuk merubah passwoprd dapat dilakukan pada menu lupa password saat login
                        <br>
                        <button type="submit" class="btn btn-primary mr-2 mt-2">Simpan</button>
                        <a href="{{url('/home')}}" class="btn btn-light">Home</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
