@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard Sistem Absensi</h1>
@stop

@section('content')

<div class="row mb-3">

    <div class="col-12">

        <div class="card">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <h4>
                            Selamat Datang,
                            <b>{{ Auth::user()->name }}</b>
                        </h4>

                        <p class="text-muted mb-0">
                            Sistem Absensi Siswa SMK Mambaul Ulum Kota Jambi
                        </p>

                    </div>

                    <div class="col-md-6 text-md-right mt-3 mt-md-0">

                        <h5>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</h5>

                        <h3 id="jam"></h3>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $jumlahUser ?? 0 }}</h3>
                <p>Total User</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('users.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $guru ?? 0 }}</h3>
                <p>Guru</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <a href="{{ route('guru.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $siswa ?? 0 }}</h3>
                <p>Siswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('siswa.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $jurusan ?? 0 }}</h3>
                <p>Jurusan</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('jurusan.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $kelas ?? 0 }}</h3>
                <p>Kelas</p>
            </div>
            <div class="icon">
                <i class="fas fa-door-open"></i>
            </div>
            <a href="{{ route('kelas.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $mapel ?? 0 }}</h3>
                <p>Mata Pelajaran</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="{{ route('mapel.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-dark">
            <div class="inner">
                <h3>{{ $jadwal ?? 0 }}</h3>
                <p>Jadwal</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <a href="{{ route('jadwal.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-teal">
            <div class="inner">
                <h3>{{ $absensi ?? 0 }}</h3>
                <p>Absensi</p>
            </div>
            <div class="icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <a href="{{ route('absensi.index') }}" class="small-box-footer">
                Kelola <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Menu Cepat
                </h3>
            </div>

            <div class="card-body">

                <a href="{{ route('absensi.index') }}" class="btn btn-primary mb-2">
                    <i class="fas fa-clipboard-check"></i>
                    Absensi
                </a>

                <a href="{{ route('laporan.index') }}" class="btn btn-danger mb-2">
                    <i class="fas fa-file-pdf"></i>
                    Laporan
                </a>

                <a href="{{ route('jadwal.index') }}" class="btn btn-success mb-2">
                    <i class="fas fa-calendar"></i>
                    Jadwal
                </a>

                <a href="{{ route('siswa.index') }}" class="btn btn-info mb-2">
                    <i class="fas fa-user-graduate"></i>
                    Siswa
                </a>

            </div>

        </div>

    </div>

</div>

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