@extends('adminlte::page')

@section('title', 'Laporan Absensi')

@section('content_header')
<h1>Laporan Absensi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter"></i>
            Filter Laporan Absensi
        </h3>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('laporan.index') }}">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <label>Tanggal</label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}">

                </div>

                <div class="col-md-3 mb-3">

                    <label>Kelas</label>

                    <select
                        name="kelas_id"
                        class="form-control">

                        <option value="">Semua Kelas</option>

                        @foreach($kelas as $k)

                            <option value="{{ $k->id }}"
                                {{ request('kelas_id') == $k->id ? 'selected' : '' }}>

                                {{ $k->nama_kelas }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <label>Guru</label>

                    <select
                        name="guru_id"
                        class="form-control">

                        <option value="">Semua Guru</option>

                        @foreach($guru as $g)

                            <option value="{{ $g->id }}"
                                {{ request('guru_id') == $g->id ? 'selected' : '' }}>

                                {{ $g->nama_guru }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <label>Mata Pelajaran</label>

                    <select
                        name="mapel_id"
                        class="form-control">

                        <option value="">Semua Mata Pelajaran</option>

                        @foreach($mapel as $m)

                            <option value="{{ $m->id }}"
                                {{ request('mapel_id') == $m->id ? 'selected' : '' }}>

                                {{ $m->nama_mapel }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="mt-3">

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="fas fa-search"></i>
                    Filter

                </button>

                <a href="{{ route('laporan.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-sync"></i>
                    Reset

                </a>

                <a href="{{ route('laporan.pdf', request()->all()) }}"
                   class="btn btn-danger">

                    <i class="fas fa-file-pdf"></i>
                    Cetak PDF

                </a>

                <a href="{{ route('laporan.excel', request()->all()) }}"
                   class="btn btn-success">

                    <i class="fas fa-file-excel"></i>
                    Export Excel

                </a>

            </div>

        </form>

        <hr>

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($absensi as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>

                            <td>{{ optional($item->jadwal->guru)->nama_guru }}</td>

                            <td>{{ optional($item->jadwal->kelas)->nama_kelas }}</td>

                            <td>{{ optional($item->jadwal->mapel)->nama_mapel }}</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">
                                <i class="fas fa-folder-open"></i>
                                Belum ada data laporan absensi.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop