@extends('adminlte::page')

@section('title','Detail Absensi')

@section('content_header')
<h1>Detail Absensi</h1>
@stop

@section('content')

<div class="card">

<div class="card-header">

<h5>Tanggal : {{ $absensi->tanggal }}</h5>

<h5>Guru : {{ $absensi->jadwal->guru->nama_guru }}</h5>

<h5>Mapel : {{ $absensi->jadwal->mapel->nama_mapel }}</h5>

<h5>Kelas : {{ $absensi->jadwal->kelas->nama_kelas }}</h5>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>NIS</th>
<th>Nama Siswa</th>
<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($detail as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->siswa->nis }}</td>

<td>{{ $item->siswa->nama_siswa }}</td>

<td>

@if($item->status=="Hadir")

<span class="badge bg-success">Hadir</span>

@elseif($item->status=="Izin")

<span class="badge bg-warning">Izin</span>

@elseif($item->status=="Sakit")

<span class="badge bg-info">Sakit</span>

@else

<span class="badge bg-danger">Alpha</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@stop