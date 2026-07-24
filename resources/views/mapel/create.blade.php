@extends('adminlte::page')

@section('title','Tambah Mata Pelajaran')

@section('content_header')
<h1>Tambah Mata Pelajaran</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('mapel.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Kode Mata Pelajaran</label>
                <input type="text"
                       name="kode_mapel"
                       class="form-control"
                       value="{{ old('kode_mapel') }}">

                @error('kode_mapel')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama Mata Pelajaran</label>
                <input type="text"
                       name="nama_mapel"
                       class="form-control"
                       value="{{ old('nama_mapel') }}">

                @error('nama_mapel')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('mapel.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop