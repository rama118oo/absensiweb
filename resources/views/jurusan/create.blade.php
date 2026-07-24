@extends('adminlte::page')

@section('title', 'Tambah Jurusan')

@section('content_header')
<h1>Tambah Jurusan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kode Jurusan</label>
                <input type="text" name="kode_jurusan" class="form-control" value="{{ old('kode_jurusan') }}">
                @error('kode_jurusan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan') }}">
                @error('nama_jurusan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@stop