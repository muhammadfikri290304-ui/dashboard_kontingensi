<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah_terdampaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('nama_wilayah');
            $table->bigInteger('jumlah_penduduk')->default(0);
            $table->bigInteger('mengungsi')->default(0);
            $table->bigInteger('meninggal')->default(0);
            $table->bigInteger('hilang')->default(0);
            $table->bigInteger('luka_berat')->default(0);
            $table->bigInteger('luka_sedang')->default(0);
            $table->bigInteger('luka_ringan')->default(0);
            $table->bigInteger('wna_terdampak')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah_terdampaks');
    }
};
