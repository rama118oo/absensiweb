<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $jurusan = Jurusan::latest()->get();

          return view('jurusan.index', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'kode_jurusan' => 'required|unique:jurusans',
        'nama_jurusan' => 'required',
    ]);

    Jurusan::create([
        'kode_jurusan' => $request->kode_jurusan,
        'nama_jurusan' => $request->nama_jurusan,
        'deskripsi'    => $request->deskripsi,
    ]);

    return redirect()->route('jurusan.index')
                     ->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurusan $jurusan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan)
    {
    return view('jurusan.edit', compact('jurusan'));
    }

public function update(Request $request, Jurusan $jurusan)
{
    $request->validate([
        'kode_jurusan' => 'required|unique:jurusans,kode_jurusan,' . $jurusan->id,
        'nama_jurusan' => 'required',
    ]);

    $jurusan->update([
        'kode_jurusan' => $request->kode_jurusan,
        'nama_jurusan' => $request->nama_jurusan,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect()->route('jurusan.index')
                     ->with('success', 'Data berhasil diubah.');
}
    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

    return redirect()->route('jurusan.index')
                     ->with('success', 'Data berhasil dihapus.');
    }
}
