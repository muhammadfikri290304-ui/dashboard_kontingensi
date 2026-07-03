<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas_terdampaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('kategori', 100)->nullable();
            $table->string('nama_wilayah', 100)->nullable();
            $table->integer('jumlah')->default(0);
            $table->string('satuan', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_terdampaks');
    }
};
