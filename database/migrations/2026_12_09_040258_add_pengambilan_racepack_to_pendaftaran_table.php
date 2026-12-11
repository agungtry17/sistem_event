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
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->timestamp('racepack_diambil_at')->nullable()->after('status_racepack');
            $table->string('racepack_pengambil', 100)->nullable()->after('racepack_diambil_at');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['racepack_diambil_at', 'racepack_pengambil']);
        });
    }
};
