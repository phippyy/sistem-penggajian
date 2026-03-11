<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('id_karyawan');
    $table->string('nama_karyawan');
    $table->date('tanggal');
    $table->time('jam_masuk')->nullable();
    $table->time('jam_istirahat')->nullable();
    $table->time('jam_kembali')->nullable();
    $table->time('jam_pulang')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
