@extends('adminlte::page')

@section('title','Edit Jadwal')

@section('content_header')
<h1>Edit Jadwal</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Guru</label>
                <select name="guru_id" class="form-control">

                    @foreach($guru as $item)
                        <option value="{{ $item->id }}"
                            {{ $item->id == $jadwal->guru_id ? 'selected' : '' }}>
                            {{ $item->nama_guru }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Mata Pelajaran</label>
                <select name="mapel_id" class="form-control">

                    @foreach($mapel as $item)
                        <option value="{{ $item->id }}"
                            {{ $item->id == $jadwal->mapel_id ? 'selected' : '' }}>
                            {{ $item->nama_mapel }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">

                    @foreach($kelas as $item)
                        <option value="{{ $item->id }}"
                            {{ $item->id == $jadwal->kelas_id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Hari</label>
                <select name="hari" class="form-control">

                    <option value="Senin" {{ $jadwal->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ $jadwal->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ $jadwal->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ $jadwal->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ $jadwal->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    <option value="Sabtu" {{ $jadwal->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>

                </select>
            </div>

            <div class="mb-3">
                <label>Jam Mulai</label>
                <input type="time"
                       name="jam_mulai"
                       class="form-control"
                       value="{{ $jadwal->jam_mulai }}">
            </div>

            <div class="mb-3">
                <label>Jam Selesai</label>
                <input type="time"
                       name="jam_selesai"
                       class="form-control"
                       value="{{ $jadwal->jam_selesai }}">
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop