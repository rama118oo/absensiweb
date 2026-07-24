@extends('adminlte::page')

@section('title', 'Data Jurusan')

@section('content_header')
<h1>Data Jurusan</h1>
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

        <a href="{{ route('jurusan.create') }}" class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Jurusan

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th>Kode Jurusan</th>
                        <th>Nama Jurusan</th>
                        <th>Deskripsi</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($jurusan as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->kode_jurusan }}</td>

                        <td>{{ $item->nama_jurusan }}</td>

                        <td>{{ $item->deskripsi }}</td>

                        <td>

                            <a href="{{ route('jurusan.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>
                                Edit

                            </a>

                            <form action="{{ route('jurusan.destroy', $item->id) }}"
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

                        <td colspan="5" class="text-center">

                            <i class="fas fa-folder-open"></i>
                            Belum ada data jurusan.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop