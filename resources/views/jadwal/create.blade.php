@extends('adminlte::page')

@section('title','Tambah Jadwal')

@section('content_header')
<h1>Tambah Jadwal</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">

<form action="{{ route('jadwal.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Guru</label>
<select name="guru_id" class="form-control">

@foreach($guru as $item)
<option value="{{ $item->id }}">
{{ $item->nama_guru }}
</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label>Mata Pelajaran</label>
<select name="mapel_id" class="form-control">

@foreach($mapel as $item)
<option value="{{ $item->id }}">
{{ $item->nama_mapel }}
</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label>Kelas</label>
<select name="kelas_id" class="form-control">

@foreach($kelas as $item)
<option value="{{ $item->id }}">
{{ $item->nama_kelas }}
</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label>Hari</label>

<select name="hari" class="form-control">
<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>
</select>

</div>

<div class="mb-3">
<label>Jam Mulai</label>
<input type="time"
name="jam_mulai"
class="form-control">
</div>

<div class="mb-3">
<label>Jam Selesai</label>
<input type="time"
name="jam_selesai"
class="form-control">
</div>

<button class="btn btn-success">
Simpan
</button>

<a href="{{ route('jadwal.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

@stop