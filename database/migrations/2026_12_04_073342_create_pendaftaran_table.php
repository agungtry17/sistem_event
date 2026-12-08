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
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori_lomba')->restrictOnDelete();
            $table->string('nomor_dada', 10)->nullable();
            $table->enum('status_bayar', ['menunggu', 'lunas', 'batal'])->default('menunggu');
            $table->enum('status_racepack', ['belum', 'sudah'])->default('belum');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['kategori_id', 'nomor_dada']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
