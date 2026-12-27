<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['keuntungan', 'biaya']);
            $table->decimal('bobot_bawaan', 5, 4);
            $table->string('satuan', 20);
            $table->decimal('nilai_minimum', 15, 4)->default(0);
            $table->decimal('nilai_maksimum', 15, 4)->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
