<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Laporan Absensi</title>

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid #000;
}

th{
    background:#f2f2f2;
}

th,td{
    padding:8px;
    text-align:left;
}

</style>

</head>

<body>

<h2>LAPORAN ABSENSI SISWA</h2>

<table>

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Guru</th>
<th>Kelas</th>
<th>Mata Pelajaran</th>

</tr>

</thead>

<tbody>

@foreach($absensi as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->tanggal }}</td>

<td>{{ $item->jadwal->guru->nama_guru }}</td>

<td>{{ $item->jadwal->kelas->nama_kelas }}</td>

<td>{{ $item->jadwal->mapel->nama_mapel }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>