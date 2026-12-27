<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_rekomendasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riwayat_perhitungan_id')->constrained('riwayat_perhitungan')->cascadeOnDelete();
            $table->foreignId('paket_wifi_id')->nullable()->constrained('paket_wifi')->nullOnDelete();
            $table->string('kode_paket', 10);
            $table->string('nama_paket', 100);
            $table->string('nama_provider', 100);
            $table->decimal('jarak_positif', 12, 8);
            $table->decimal('jarak_negatif', 12, 8);
            $table->decimal('nilai_preferensi', 12, 8);
            $table->integer('peringkat');
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasi');
    }
};
