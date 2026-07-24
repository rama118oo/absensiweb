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