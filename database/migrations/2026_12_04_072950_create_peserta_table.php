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
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik', 16)->unique();
            $table->string('email')->nullable();
            $table->string('telepon', 20);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['putra', 'putri']);
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', '-'])->default('-');
            $table->string('kontak_darurat_nama');
            $table->string('kontak_darurat_telp', 20);
            $table->enum('ukuran_jersey', ['XS', 'S', 'M', 'L', 'XL', 'XXL'])->default('M');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
