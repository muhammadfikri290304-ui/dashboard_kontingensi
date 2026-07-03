<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('album_petas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('judul_peta');
            $table->string('gambar');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('album_petas');
    }
};
