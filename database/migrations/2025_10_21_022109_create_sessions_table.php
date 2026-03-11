<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // DIMATIKAN
        // Karena tabel `sessions` sudah ada di database.
        return;
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
