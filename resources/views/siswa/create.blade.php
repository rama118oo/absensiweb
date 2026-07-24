@extends('adminlte::page')

@section('title','Tambah Siswa')

@section('content_header')
<h1>Tambah Siswa</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('siswa.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">

                    <option value="">-- Pilih Kelas --</option>

                    @foreach($kelas as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>NIS</label>
                <input type="text" name="nis" class="form-control">
            </div>

            <div class="mb-3">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control">
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin" class="form-control">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop