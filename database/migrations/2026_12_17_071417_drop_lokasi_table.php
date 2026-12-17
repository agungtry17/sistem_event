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
        Schema::dropIfExists('lokasi');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_lomba')->nullOnDelete();
            $table->string('jenis', 20); // start / finish / water_station
            $table->string('nama', 150);
            $table->string('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('link_maps')->nullable();
            $table->decimal('kilometer', 5, 2)->nullable();  // khusus water station
            $table->string('fasilitas')->nullable();         // khusus water station
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
};
