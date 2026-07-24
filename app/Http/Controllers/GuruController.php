<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru = Guru::latest()->get();

    return view('guru.index', compact('guru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nip' => 'required|unique:gurus',
        'nama_guru' => 'required',
        'jenis_kelamin' => 'required',
        ]);

        Guru::create($request->all());

        return redirect()->route('guru.index')
                     ->with('success','Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
        'nip' => 'required|unique:gurus,nip,' . $guru->id,
        'nama_guru' => 'required',
        'jenis_kelamin' => 'required',
        ]);

        $guru->update([
        'nip' => $request->nip,
        'nama_guru' => $request->nama_guru,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('guru.index')
                     ->with('success', 'Data berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')
                     ->with('success', 'Data berhasil dihapus.');
    }
}
