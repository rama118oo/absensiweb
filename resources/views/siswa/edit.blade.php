@extends('adminlte::page')

@section('title','Edit Siswa')

@section('content_header')
<h1>Edit Siswa</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('siswa.update',$siswa->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">

                    @foreach($kelas as $item)

                        <option value="{{ $item->id }}"
                            {{ $item->id == $siswa->kelas_id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>NIS</label>
                <input type="text" name="nis"
                       value="{{ old('nis',$siswa->nis) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>NISN</label>
                <input type="text" name="nisn"
                       value="{{ old('nisn',$siswa->nisn) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa"
                       value="{{ old('nama_siswa',$siswa->nama_siswa) }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin" class="form-control">

                    <option value="Laki-laki"
                        {{ $siswa->jenis_kelamin=='Laki-laki'?'selected':'' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ $siswa->jenis_kelamin=='Perempuan'?'selected':'' }}>
                        Perempuan
                    </option>

                </select>

            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat"
                          class="form-control">{{ old('alamat',$siswa->alamat) }}</textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp',$siswa->no_hp) }}"
                       class="form-control">
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('siswa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop