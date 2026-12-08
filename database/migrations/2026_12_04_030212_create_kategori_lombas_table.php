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
        Schema::create('kategori_lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->string('nama', 100);
            $table->decimal('jarak_km', 5, 2);
            $table->unsignedInteger('biaya')->default(0);
            $table->unsignedInteger('kuota');
            $table->unsignedTinyInteger('usia_minimum')->default(0);
            $table->enum('jenis_kelamin', ['umum', 'putra', 'putri'])->default('umum');
            $table->time('waktu_mulai')->nullable();
            $table->unsignedSmallInteger('batas_waktu_menit')->nullable();
            $table->unsignedInteger('nomor_dada_mulai')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['event_id', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_lombas');
    }
};
