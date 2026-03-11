<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel absensi yang lama jika ada
        Schema::dropIfExists('absensi');
        
        // Buat tabel absensi yang baru dengan struktur lengkap
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->string('id_karyawan');
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('cabang')->nullable();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->decimal('total_jam', 5, 2)->default(0);
            $table->string('status')->default('Hadir');
            $table->string('keterangan', 100)->nullable();
            $table->timestamps();
            
            $table->index(['id_karyawan', 'tanggal']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};