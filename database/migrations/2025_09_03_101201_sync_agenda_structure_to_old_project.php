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
        Schema::table('agenda', function (Blueprint $table) {
            $table->time('jam')->after('keterangan');
            $table->dropColumn(['jam_mulai', 'jam_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            $table->dropColumn('jam');
            $table->time('jam_mulai')->nullable()->after('keterangan');
            $table->time('jam_selesai')->nullable()->after('jam_mulai');
        });
    }
};
