<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
 Schema::create('ews', function (Blueprint $table) {
            $table->id();

            // Relasi ke ancamans (opsional tapi disarankan)
            $table->foreignId('ancaman_id')
                  ->nullable()
                  ->constrained('ancamans')
                  ->nullOnDelete();

            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('kab_kota')->nullable();
            $table->string('kepemilikan')->nullable();
            $table->year('tahun')->nullable();

            $table->decimal('lintang', 10, 6)->nullable();
            $table->decimal('bujur', 10, 6)->nullable();

            $table->text('keterangan')->nullable();

            $table->enum('kondisi', ['Aktif', 'Tidak Aktif', 'Rusak'])
                  ->default('Tidak Aktif');

            $table->string('no_1')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ews');
    }
};
