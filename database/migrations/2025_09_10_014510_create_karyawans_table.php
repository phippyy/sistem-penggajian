<?php

// database/migrations/xxxx_xx_xx_create_karyawans_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('employee_code')->unique();
    $table->string('nama_lengkap');
    $table->string('cabang');
    $table->string('jabatan');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
