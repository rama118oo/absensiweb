<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\DetailAbsensi;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with('jadwal')->latest()->get();

        return view('absensi.index', compact('absensi'));
    }

    public function create()
    {
        $jadwal = Jadwal::with(['guru','kelas','mapel'])->get();

        return view('absensi.create', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jadwal_id' => 'required',
        ]);

        Absensi::create([
            'tanggal' => $request->tanggal,
            'jadwal_id' => $request->jadwal_id,
        ]);

        return redirect()->route('absensi.index')
            ->with('success','Absensi berhasil dibuat');
    }

    public function show(Absensi $absensi)
    {
        //
    }

    public function edit(Absensi $absensi)
    {
        $jadwal = Jadwal::all();

        return view('absensi.edit', compact('absensi','jadwal'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $absensi->update([
            'tanggal' => $request->tanggal,
            'jadwal_id' => $request->jadwal_id,
        ]);

        return redirect()->route('absensi.index')
            ->with('success','Data berhasil diubah');
    }
    public function input(Absensi $absensi)
    {
        $jadwal = $absensi->jadwal;
        
        $siswa = Siswa::where('kelas_id', $jadwal->kelas_id)
                    ->orderBy('nama_siswa')
                    ->get();

    return view('absensi.input', compact('absensi','siswa'));
    }
    public function simpanDetail(Request $request, Absensi $absensi)
    {
        foreach($request->status as $siswa_id => $status){
            DetailAbsensi::create([
                'absensi_id'=>$absensi->id,
                'siswa_id'=>$siswa_id,
                'status'=>$status,
            ]);
        }
        return redirect()->route('absensi.index')
            ->with('success','Absensi siswa berhasil disimpan');
    }
    public function detail(Absensi $absensi)
    {
        $detail = $absensi->detail()->with('siswa')->get();

        return view('absensi.detail', compact('absensi','detail'));
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success','Data berhasil dihapus');
    }
}