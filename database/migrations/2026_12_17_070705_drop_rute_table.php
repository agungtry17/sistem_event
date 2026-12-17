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
        Schema::dropIfExists('rute');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::create('rute', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_lomba')->nullOnDelete();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->string('peta');
            $table->string('link_peta')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }
};
