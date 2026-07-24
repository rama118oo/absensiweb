@extends('adminlte::page')

@section('title','Edit Mata Pelajaran')

@section('content_header')
<h1>Edit Mata Pelajaran</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('mapel.update',$mapel->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Mata Pelajaran</label>
                <input type="text"
                       name="kode_mapel"
                       class="form-control"
                       value="{{ old('kode_mapel',$mapel->kode_mapel) }}">
            </div>

            <div class="mb-3">
                <label>Nama Mata Pelajaran</label>
                <input type="text"
                       name="nama_mapel"
                       class="form-control"
                       value="{{ old('nama_mapel',$mapel->nama_mapel) }}">
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('mapel.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop