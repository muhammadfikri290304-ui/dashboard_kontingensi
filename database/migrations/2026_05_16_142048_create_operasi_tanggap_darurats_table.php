<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operasi_tanggap_darurats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('nama_fase');
            $table->text('tindakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operasi_tanggap_darurats');
    }
};
