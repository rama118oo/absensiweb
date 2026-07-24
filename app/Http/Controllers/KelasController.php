<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Menampilkan daftar kelas
     */
    public function index()
    {
        $kelas = Kelas::with('jurusan')->latest()->get();

        return view('kelas.index', compact('kelas'));
    }

    /**
     * Menampilkan form tambah kelas
     */
    public function create()
    {
        $jurusan = Jurusan::all();

        return view('kelas.create', compact('jurusan'));
    }

    /**
     * Menyimpan data kelas
     */
    public function store(Request $request)
    {
        $request->validate([
        'kode_kelas' => 'required|unique:kelas',
        'nama_kelas' => 'required',
        'tingkat' => 'required',
        'jurusan_id' => 'required',
        ]);

        Kelas::create([
        'kode_kelas' => $request->kode_kelas,
        'nama_kelas' => $request->nama_kelas,
        'tingkat' => $request->tingkat,
        'jurusan_id' => $request->jurusan_id,
        ]);

        return redirect()->route('kelas.index')
                     ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit
     */
    public function edit(Kelas $kela)
    {
        $jurusan = Jurusan::all();

        return view('kelas.edit', [
        'kelas' => $kela,
        'jurusan' => $jurusan
    ]);
    }

    /**
     * Update data kelas
     */
    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
        'kode_kelas' => 'required|unique:kelas,kode_kelas,' . $kela->id,
        'nama_kelas' => 'required',
        'tingkat' => 'required',
        'jurusan_id' => 'required',
    ]);

    $kela->update([
        'kode_kelas' => $request->kode_kelas,
        'nama_kelas' => $request->nama_kelas,
        'tingkat' => $request->tingkat,
        'jurusan_id' => $request->jurusan_id,
    ]);

    return redirect()->route('kelas.index')
                     ->with('success', 'Data kelas berhasil diubah.');
    }

    /**
     * Hapus data kelas
     */
    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('kelas.index')
                     ->with('success', 'Data kelas berhasil dihapus.');
    }
}