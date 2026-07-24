@extends('adminlte::page')

@section('title', 'Data Kelas')

@section('content_header')
<h1>Data Kelas</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button" class="close" data-dismiss="alert">
        <span>&times;</span>
    </button>

</div>
@endif

<div class="card">

    <div class="card-header">

        <a href="{{ route('kelas.create') }}" class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Tambah Kelas

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th>Kode Kelas</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Jurusan</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($kelas as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->kode_kelas }}</td>

                        <td>{{ $item->nama_kelas }}</td>

                        <td>{{ $item->tingkat }}</td>

                        <td>{{ optional($item->jurusan)->nama_jurusan }}</td>

                        <td>

                            <a href="{{ route('kelas.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>
                                Edit

                            </a>

                            <form action="{{ route('kelas.destroy', $item->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="fas fa-trash"></i>
                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            <i class="fas fa-folder-open"></i>

                            Belum ada data kelas.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop