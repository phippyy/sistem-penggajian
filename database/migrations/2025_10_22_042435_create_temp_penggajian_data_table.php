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
    Schema::create('temp_penggajian_data', function (Blueprint $table) {
        $table->id();
        $table->string('session_id');
        $table->json('penggajian_data');
        $table->timestamps();
        
        $table->index('session_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_penggajian_data');
    }
};
