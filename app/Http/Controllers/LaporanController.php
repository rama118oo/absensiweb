<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with([
            'jadwal.guru',
            'jadwal.kelas',
            'jadwal.mapel'
        ]);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('guru_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('guru_id', $request->guru_id);
            });
        }

        if ($request->filled('mapel_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('mapel_id', $request->mapel_id);
            });
        }

        $absensi = $query->latest()->get();

        return view('laporan.index', [
            'absensi' => $absensi,
            'kelas'    => Kelas::all(),
            'guru'     => Guru::all(),
            'mapel'    => MataPelajaran::all(),
        ]);
    }

    public function pdf(Request $request)
    {
        $query = Absensi::with([
            'jadwal.guru',
            'jadwal.kelas',
            'jadwal.mapel'
        ]);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('guru_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('guru_id', $request->guru_id);
            });
        }

        if ($request->filled('mapel_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('mapel_id', $request->mapel_id);
            });
        }

        $absensi = $query->latest()->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('absensi'));

        return $pdf->download('laporan_absensi.pdf');
    }
    public function excel(Request $request)
    {
        $query = Absensi::with([
            'jadwal.guru',
            'jadwal.kelas',
            'jadwal.mapel'
        ]);
        
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        
        if ($request->filled('kelas_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
            $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        if ($request->filled('guru_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
            $q->where('guru_id', $request->guru_id);
            });
        }
        
        if ($request->filled('mapel_id')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
            $q->where('mapel_id', $request->mapel_id);
            });
        }
        
        $absensi = $query->latest()->get();
        
        return Excel::download(
            new LaporanExport($absensi),
            'laporan_absensi.xlsx'
        );
    }
}