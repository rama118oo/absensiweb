@extends('adminlte::page')

@section('title', '403 Forbidden')

@section('content')

<div class="text-center mt-5">

    <h1 class="display-1 text-danger">
        403
    </h1>

    <h3>
        Akses Ditolak
    </h3>

    <p>
        Anda tidak memiliki hak untuk membuka halaman ini.
    </p>

    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Kembali ke Dashboard
    </a>

</div>

@stop