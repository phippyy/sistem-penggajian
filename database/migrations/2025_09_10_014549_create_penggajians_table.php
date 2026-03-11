<?php

// database/migrations/xxxx_xx_xx_create_penggajians_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->integer('year');
            $table->integer('month');
            $table->integer('days_present')->default(0);
            $table->integer('total_work_minutes')->default(0);
            $table->integer('total_late_minutes')->default(0);
            $table->integer('total_overtime_minutes')->default(0);
            $table->bigInteger('gaji_pokok')->default(0);
            $table->bigInteger('potongan_late')->default(0);
            $table->bigInteger('tunjangan_lembur')->default(0);
            $table->bigInteger('netto')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
