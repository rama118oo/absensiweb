@extends('adminlte::page')

@section('title','Tambah Absensi')

@section('content_header')
<h1>Tambah Absensi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('absensi.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ old('tanggal') }}">

                @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Jadwal</label>

                <select name="jadwal_id" class="form-control">

                    <option value="">-- Pilih Jadwal --</option>

                    @foreach($jadwal as $j)

                    <option value="{{ $j->id }}">

                        {{ $j->hari }}
                        |
                        {{ $j->jam_mulai }}
                        -
                        {{ $j->jam_selesai }}
                        |
                        {{ $j->guru->nama_guru }}
                        |
                        {{ $j->mapel->nama_mapel }}
                        |
                        {{ $j->kelas->nama_kelas }}

                    </option>

                    @endforeach

                </select>

                @error('jadwal_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('absensi.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>
</div>

@stop