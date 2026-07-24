<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jadwal;
use App\Models\Absensi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Guru::count();
        $siswa = Siswa::count();
        $jurusan = Jurusan::count();
        $kelas = Kelas::count();
        $mapel = MataPelajaran::count();
        $jadwal = Jadwal::count();
        $absensi = Absensi::count();

        $grafik = DB::table('detail_absensis')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', compact(
            'guru',
            'siswa',
            'jurusan',
            'kelas',
            'mapel',
            'jadwal',
            'absensi',
            'grafik'
        ));
    }
}