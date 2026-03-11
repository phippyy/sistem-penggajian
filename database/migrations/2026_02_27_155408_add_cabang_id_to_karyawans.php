<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('karyawans', function (Blueprint $table) {
        $table->foreign('id_cabang')
              ->references('id')
              ->on('cabangs')
              ->onUpdate('cascade')
              ->onDelete('restrict');
    });
}

public function down()
{
    Schema::table('karyawans', function (Blueprint $table) {
        $table->dropForeign(['id_cabang']);
    });
}
};
