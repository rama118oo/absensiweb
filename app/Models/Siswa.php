<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'nis',
        'nisn',
        'nama_siswa',
        'jenis_kelamin',
        'alamat',
        'no_hp',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
    public function detailAbsensi()
    {
    return $this->hasMany(DetailAbsensi::class);
    }
}