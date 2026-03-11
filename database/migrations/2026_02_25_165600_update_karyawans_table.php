<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('karyawans', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->after('id');
        $table->string('id_karyawan')->nullable()->after('user_id');
        $table->string('jabatan')->nullable()->after('nama');
        $table->string('cabang')->nullable()->after('jabatan');
        $table->string('no_rekening')->nullable()->after('gaji_pokok');
    });
}

public function down()
{
    Schema::table('karyawans', function (Blueprint $table) {
        $table->dropColumn([
            'user_id',
            'id_karyawan',
            'jabatan',
            'cabang',
            'no_rekening'
        ]);
    });
}
};