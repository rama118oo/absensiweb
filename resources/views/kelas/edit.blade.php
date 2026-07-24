@extends('adminlte::page')

@section('title','Edit Kelas')

@section('content_header')
<h1>Edit Kelas</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('kelas.update',$kelas->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Kelas</label>
                <input type="text"
                       name="kode_kelas"
                       class="form-control"
                       value="{{ $kelas->kode_kelas }}">
            </div>

            <div class="mb-3">
                <label>Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       class="form-control"
                       value="{{ $kelas->nama_kelas }}">
            </div>

            <div class="mb-3">
                <label>Tingkat</label>

                <select name="tingkat" class="form-control">

                    <option value="X" {{ $kelas->tingkat=='X'?'selected':'' }}>X</option>

                    <option value="XI" {{ $kelas->tingkat=='XI'?'selected':'' }}>XI</option>

                    <option value="XII" {{ $kelas->tingkat=='XII'?'selected':'' }}>XII</option>

                </select>

            </div>

            <div class="mb-3">
                <label>Jurusan</label>

                <select name="jurusan_id" class="form-control">

                    @foreach($jurusan as $item)

                        <option value="{{ $item->id }}"
                            {{ $kelas->jurusan_id==$item->id ? 'selected' : '' }}>

                            {{ $item->nama_jurusan }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('kelas.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop