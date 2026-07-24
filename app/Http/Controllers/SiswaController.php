<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->latest()->get();

        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();

        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required|unique:siswas',
            'nisn' => 'required|unique:siswas',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')
                         ->with('success','Data berhasil ditambahkan');
    }

    public function show(Siswa $siswa)
    {
        //
    }

    public function edit(Siswa $siswa)
    {
         $kelas = Kelas::all();

         return view('siswa.edit', compact('siswa','kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nisn' => 'required|unique:siswas,nisn,' . $siswa->id,
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')
                         ->with('success','Data berhasil diubah');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
                         ->with('success','Data berhasil dihapus');
    }
}