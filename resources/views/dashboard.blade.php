@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard Sistem Absensi</h1>
@stop

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-body">

                <h3>
                    Selamat Datang,
                    <b>{{ Auth::user()->name }}</b>
                </h3>

                <hr>

                <div class="row">

                    <div class="col-md-6">

                        <h5>Tanggal</h5>

                        <h4>
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </h4>

                    </div>

                    <div class="col-md-6 text-right">

                        <h5>Jam</h5>

                        <h2 id="jam"></h2>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ===================== DASHBOARD ADMIN ===================== --}}
@if(Auth::user()->role == 'admin')

<div class="row">

    <div class="col-lg-3 col-6">

        <div class="small-box bg-info">

            <div class="inner">
                <h3>{{ $guru }}</h3>
                <p>Guru</p>
            </div>

            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>

            <a href="{{ route('guru.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-success">

            <div class="inner">
                <h3>{{ $siswa }}</h3>
                <p>Siswa</p>
            </div>

            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>

            <a href="{{ route('siswa.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-warning">

            <div class="inner">
                <h3>{{ $jurusan }}</h3>
                <p>Jurusan</p>
            </div>

            <div class="icon">
                <i class="fas fa-school"></i>
            </div>

            <a href="{{ route('jurusan.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-danger">

            <div class="inner">
                <h3>{{ $kelas }}</h3>
                <p>Kelas</p>
            </div>

            <div class="icon">
                <i class="fas fa-door-open"></i>
            </div>

            <a href="{{ route('kelas.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="small-box bg-primary">

            <div class="inner">
                <h3>{{ $mapel }}</h3>
                <p>Mata Pelajaran</p>
            </div>

            <div class="icon">
                <i class="fas fa-book"></i>
            </div>

            <a href="{{ route('mapel.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="small-box bg-secondary">

            <div class="inner">
                <h3>{{ $jadwal }}</h3>
                <p>Jadwal</p>
            </div>

            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <a href="{{ route('jadwal.index') }}" class="small-box-footer">
                Kelola
            </a>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="small-box bg-teal">

            <div class="inner">
                <h3>{{ $absensi }}</h3>
                <p>Absensi</p>
            </div>

            <div class="icon">
                <i class="fas fa-clipboard-check"></i>
            </div>

            <a href="{{ route('absensi.index') }}" class="small-box-footer">
                Masuk
            </a>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="small-box bg-maroon">

            <div class="inner">
                <h3><i class="fas fa-file-pdf"></i></h3>
                <p>Laporan Absensi</p>
            </div>

            <div class="icon">
                <i class="fas fa-print"></i>
            </div>

            <a href="{{ route('laporan.index') }}" class="small-box-footer">
                Buka Laporan
            </a>

        </div>

    </div>

</div>

@endif

{{-- ===================== DASHBOARD GURU ===================== --}}
@if(Auth::user()->role == 'guru')

<div class="row">

    <div class="col-lg-6">

        <div class="small-box bg-success">

            <div class="inner">
                <h3>{{ $absensi }}</h3>
                <p>Absensi</p>
            </div>

            <div class="icon">
                <i class="fas fa-clipboard-check"></i>
            </div>

            <a href="{{ route('absensi.index') }}" class="small-box-footer">
                Masuk
            </a>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="small-box bg-danger">

            <div class="inner">
                <h3><i class="fas fa-file-pdf"></i></h3>
                <p>Laporan Absensi</p>
            </div>

            <div class="icon">
                <i class="fas fa-print"></i>
            </div>

            <a href="{{ route('laporan.index') }}" class="small-box-footer">
                Buka Laporan
            </a>

        </div>

    </div>

</div>

@endif

@stop

@section('js')

<script>

function updateClock(){

    let now = new Date();

    let jam = String(now.getHours()).padStart(2,'0');
    let menit = String(now.getMinutes()).padStart(2,'0');
    let detik = String(now.getSeconds()).padStart(2,'0');

    document.getElementById('jam').innerHTML =
        jam + ":" + menit + ":" + detik;

}

setInterval(updateClock,1000);

updateClock();

</script>

@stop