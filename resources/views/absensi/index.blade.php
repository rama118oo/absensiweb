@extends('adminlte::page')

@section('title', 'Data Absensi')

@section('plugins.Datatables', true)

@section('content_header')
<h1>Data Absensi</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

        <h3 class="card-title mb-2 mb-md-0">
            Data Absensi
        </h3>

        <a href="{{ route('absensi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Absensi
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table id="tableAbsensi" class="table table-bordered table-striped table-hover">

                <thead class="thead-dark">

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Hari</th>
                        <th width="260">Aksi</th>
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

                    <td>{{ $item->jadwal->hari }}</td>

                    <td>

                        <div class="btn-group" role="group">

                            <a href="{{ route('absensi.input',$item->id) }}"
                               class="btn btn-success btn-sm">
                                <i class="fas fa-user-check"></i>
                                Input
                            </a>

                            <a href="{{ route('absensi.detail',$item->id) }}"
                               class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                                Detail
                            </a>

                            <a href="{{ route('absensi.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>

                            <form action="{{ route('absensi.destroy',$item->id) }}"
                                  method="POST"
                                  style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="fas fa-trash"></i>
                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">
                        Belum ada data absensi.
                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop

@section('js')

<script>

$(function () {

    $("#tableAbsensi").DataTable({

        responsive: true,
        autoWidth: false,
        lengthChange: true,
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            }
        }

    });

});

</script>

@stop