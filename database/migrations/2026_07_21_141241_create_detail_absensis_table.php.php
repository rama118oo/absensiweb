<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_absensis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('absensi_id')
                  ->constrained('absensis')
                  ->cascadeOnDelete();

            $table->foreignId('siswa_id')
                  ->constrained('siswas')
                  ->cascadeOnDelete();

            $table->enum('status', [
                'Hadir',
                'Izin',
                'Sakit',
                'Alpha'
            ]);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_absensis');
    }
};