<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('arsip_gaji', function (Blueprint $table) {
            $table->id();
            $table->string('bulan');
            $table->year('tahun');
            $table->text('catatan')->nullable();
            $table->json('data_gaji');
            $table->integer('total_karyawan');
            $table->decimal('total_gaji', 15, 2);
            $table->decimal('total_potongan', 15, 2);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['bulan', 'tahun']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('arsip_gaji');
    }
};