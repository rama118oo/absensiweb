@extends('adminlte::page')

@section('title','Edit Guru')

@section('content_header')
<h1>Edit Guru</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('guru.update', $guru->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control"
                       value="{{ old('nip', $guru->nip) }}">
                @error('nip')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control"
                       value="{{ old('nama_guru', $guru->nama_guru) }}">
                @error('nama_guru')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">

                    <option value="Laki-laki"
                        {{ $guru->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ $guru->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ old('alamat', $guru->alamat) }}</textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="{{ old('no_hp', $guru->no_hp) }}">
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop