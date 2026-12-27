<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_wifi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('provider');
            $table->string('kode', 10)->unique();
            $table->string('nama_paket', 100);
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_wifi');
    }
};
