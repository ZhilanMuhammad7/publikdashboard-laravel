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
        Schema::table('documentation_rooms', function (Blueprint $table) {
            // TAMBAHIN INI
            $table->string('media_type')->nullable()->after('gambar_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documentation_rooms', function (Blueprint $table) {
            // TAMBAHIN INI
            $table->dropColumn('media_type');
        });
    }
};
