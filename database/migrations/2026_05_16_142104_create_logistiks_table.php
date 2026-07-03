<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logistiks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ancaman_id')->constrained('ancamans')->cascadeOnDelete();
            $table->string('nama_logistik');
            $table->integer('jumlah')->default(0);
            $table->string('satuan')->nullable();
            $table->enum('status_ketersediaan', ['aman', 'menipis', 'habis'])->default('aman');
            $table->integer('persentase')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logistiks');
    }
};
