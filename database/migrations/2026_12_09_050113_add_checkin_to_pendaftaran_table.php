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
            $table->string('kode_checkin', 12)->nullable()->unique()->after('racepack_pengambil');
            $table->timestamp('checkin_at')->nullable()->after('kode_checkin');
        });

        // Beri kode untuk pendaftaran yang sudah ada
        DB::table('pendaftaran')->whereNull('kode_checkin')->orderBy('id')->each(function ($row) {
            DB::table('pendaftaran')
                ->where('id', $row->id)
                ->update(['kode_checkin' => strtoupper(Str::random(10))]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropUnique(['kode_checkin']);
            $table->dropColumn(['kode_checkin', 'checkin_at']);
        });
    }
};
