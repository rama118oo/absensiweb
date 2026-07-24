<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['guru','kelas','mapel'])->latest()->get();

        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $guru = Guru::all();
        $kelas = Kelas::all();
        $mapel = MataPelajaran::all();

        return view('jadwal.create', compact('guru','kelas','mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required',
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        Jadwal::create([
            'guru_id'     => $request->guru_id,
            'kelas_id'    => $request->kelas_id,
            'mapel_id'    => $request->mapel_id,
            'hari'        => $request->hari,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil ditambahkan');
    }

    public function show(Jadwal $jadwal)
    {
        //
    }

    public function edit(Jadwal $jadwal)
    {
        $guru = Guru::all();
        $kelas = Kelas::all();
        $mapel = MataPelajaran::all();

        return view('jadwal.edit', compact('jadwal','guru','kelas','mapel'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'guru_id' => 'required',
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $jadwal->update([
            'guru_id'     => $request->guru_id,
            'kelas_id'    => $request->kelas_id,
            'mapel_id'    => $request->mapel_id,
            'hari'        => $request->hari,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil diubah');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil dihapus');
    }
}