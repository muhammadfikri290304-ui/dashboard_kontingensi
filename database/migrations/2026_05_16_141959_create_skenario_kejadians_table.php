<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skenario_kejadians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('waktu_kejadian')->nullable();
            $table->text('lokasi')->nullable();
            $table->text('pemicu')->nullable();
            $table->string('jarak')->nullable();
            $table->text('gelombang_pertama')->nullable();
            $table->text('gelombang_lanjutan')->nullable();
            $table->string('landaan_tsunami')->nullable();
            $table->string('durasi')->nullable();
            $table->text('peringatan_dini')->nullable();
            $table->text('cakupan_wilayah')->nullable();
            $table->text('video_url')->nullable();
            $table->timestamps();

            // Kolom spesifik gunung api
            $table->string('jenis_erupsi', 100)->nullable();
            $table->string('potensi_lahar', 100)->nullable();
            $table->string('arah_luncuran', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skenario_kejadians');
    }
};
