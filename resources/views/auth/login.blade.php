@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header')
<h3 class="text-center">
    <b>SISTEM ABSENSI SISWA</b><br>
    <small>SMK Mambaul Ulum Kota Jambi</small>
</h3>
@stop

@section('auth_body')

<div class="row">

    <div class="col-md-6 border-right">

        <h4 class="text-center mb-3">
            Login
        </h4>
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <input type="email"
                       class="form-control"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Email"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       class="form-control"
                       name="password"
                       placeholder="Password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Login
            </button>

        </form>

    </div>

    <div class="col-md-6">

        <h4 class="text-center mb-3">
            Daftar Akun
        </h4>
        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <input type="text"
                       class="form-control"
                       name="name"
                       placeholder="Nama Lengkap"
                       required>
            </div>

            <div class="form-group">
                <input type="email"
                       class="form-control"
                       name="email"
                       placeholder="Email"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       class="form-control"
                       name="password"
                       placeholder="Password"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       class="form-control"
                       name="password_confirmation"
                       placeholder="Konfirmasi Password"
                       required>
            </div>

            <button type="submit" class="btn btn-success btn-block">
                Daftar
            </button>

        </form>

    </div>

</div>

@stop