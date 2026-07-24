@extends('adminlte::page')

@section('title','Edit Absensi')

@section('content_header')
<h1>Edit Absensi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('absensi.update',$absensi->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Tanggal</label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $absensi->tanggal }}">
            </div>

            <div class="mb-3">

                <label>Jadwal</label>

                <select name="jadwal_id" class="form-control">

                    @foreach($jadwal as $j)

                    <option value="{{ $j->id }}"
                        {{ $absensi->jadwal_id==$j->id?'selected':'' }}>

                        {{ $j->hari }}
                        |
                        {{ $j->guru->nama_guru }}
                        |
                        {{ $j->mapel->nama_mapel }}
                        |
                        {{ $j->kelas->nama_kelas }}

                    </option>

                    @endforeach

                </select>

            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('absensi.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>
</div>

@stop