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
        Schema::create('ambassador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_lomba')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('jenis', 20); // pacer / ambassador
            $table->string('foto');
            $table->time('target_waktu')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram', 30)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambassador');
    }
};
