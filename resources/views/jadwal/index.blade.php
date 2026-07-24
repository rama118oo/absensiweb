@extends('adminlte::page')

@section('title', 'Data Jadwal')

@section('content_header')
<h1>Data Jadwal</h1>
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

        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Jadwal

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($jadwal as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->hari }}</td>

                        <td>

                            {{ $item->jam_mulai }}
                            -
                            {{ $item->jam_selesai }}

                        </td>

                        <td>{{ optional($item->kelas)->nama_kelas }}</td>

                        <td>{{ optional($item->mapel)->nama_mapel }}</td>

                        <td>{{ optional($item->guru)->nama_guru }}</td>

                        <td>

                            <a href="{{ route('jadwal.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>
                                Edit

                            </a>

                            <form action="{{ route('jadwal.destroy', $item->id) }}"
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

                        <td colspan="7" class="text-center">

                            <i class="fas fa-folder-open"></i>
                            Belum ada data jadwal.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop