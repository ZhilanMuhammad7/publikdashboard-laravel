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
        Schema::create('statistic_overrides', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'total_pengumuman', 'total_karyawan', dll
            $table->string('label'); // "Total Pengumuman"
            $table->string('override_value')->nullable(); // Angka/teks manual dari admin
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistic_overrides');
    }
};