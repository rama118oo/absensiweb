<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->cascadeOnDelete();

            $table->string('nis')->unique();
            $table->string('nisn')->unique();

            $table->string('nama_siswa');

            $table->enum('jenis_kelamin',[
                'Laki-laki',
                'Perempuan'
            ]);

            $table->text('alamat')->nullable();

            $table->string('no_hp')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};