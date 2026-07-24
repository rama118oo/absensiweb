@extends('adminlte::page')

@section('title', 'Edit Jurusan')

@section('content_header')
<h1>Edit Jurusan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Jurusan</label>
                <input type="text"
                       name="kode_jurusan"
                       class="form-control"
                       value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}">
            </div>

            <div class="mb-3">
                <label>Nama Jurusan</label>
                <input type="text"
                       name="nama_jurusan"
                       class="form-control"
                       value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="3">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop