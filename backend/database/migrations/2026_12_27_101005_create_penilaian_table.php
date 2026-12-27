<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_wifi_id')->constrained('paket_wifi');
            $table->foreignId('kriteria_id')->constrained('kriteria');
            $table->decimal('nilai', 15, 4);
            $table->string('sumber_data', 255)->nullable();
            $table->date('tanggal_data')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->unique(['paket_wifi_id', 'kriteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
