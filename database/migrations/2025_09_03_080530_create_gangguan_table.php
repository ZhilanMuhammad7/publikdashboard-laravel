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
        Schema::create('gangguan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('lokasi', 100);
            $table->text('deskripsi');
            $table->enum('status', ['Dalam Perbaikan', 'Selesai', 'Tertunda'])->default('Dalam Perbaikan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gangguan');
    }
};