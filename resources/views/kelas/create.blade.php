@extends('adminlte::page')

@section('title','Tambah Kelas')

@section('content_header')
<h1>Tambah Kelas</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kode Kelas</label>
                <input type="text"
                       name="kode_kelas"
                       class="form-control"
                       value="{{ old('kode_kelas') }}">
            </div>

            <div class="mb-3">
                <label>Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       class="form-control"
                       value="{{ old('nama_kelas') }}">
            </div>

            <div class="mb-3">
                <label>Tingkat</label>

                <select name="tingkat" class="form-control">
                    <option value="">Pilih Tingkat</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>

            </div>

            <div class="mb-3">

                <label>Jurusan</label>

                <select name="jurusan_id" class="form-control">

                    <option value="">Pilih Jurusan</option>

                    @foreach($jurusan as $item)

                        <option value="{{ $item->id }}">
                            {{ $item->nama_jurusan }}
                        </option>

                    @endforeach

                </select>

            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('kelas.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop