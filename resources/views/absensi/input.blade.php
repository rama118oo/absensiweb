@extends('adminlte::page')

@section('title','Input Absensi Siswa')

@section('content_header')
<h1>Input Absensi Siswa</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <h5>
            Tanggal : {{ $absensi->tanggal }}
        </h5>

        <h5>
            Guru : {{ $absensi->jadwal->guru->nama_guru }}
        </h5>

        <h5>
            Mata Pelajaran : {{ $absensi->jadwal->mapel->nama_mapel }}
        </h5>

        <h5>
            Kelas : {{ $absensi->jadwal->kelas->nama_kelas }}
        </h5>

    </div>

    <div class="card-body">

        <form action="{{ route('absensi.simpan',$absensi->id) }}" method="POST">

            @csrf

            <table class="table table-bordered">

                <thead>

                <tr>

                    <th width="50">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th width="200">Status</th>

                </tr>

                </thead>

                <tbody>

                @foreach($siswa as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->nis }}</td>

                    <td>{{ $item->nama_siswa }}</td>

                    <td>

                        <select
                            name="status[{{ $item->id }}]"
                            class="form-control">

                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpha">Alpha</option>

                        </select>

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

            <button class="btn btn-success">
                Simpan Absensi
            </button>

            <a href="{{ route('absensi.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop