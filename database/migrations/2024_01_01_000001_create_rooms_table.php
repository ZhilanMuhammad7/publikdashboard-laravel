<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Tambahkan import DB facade

return new class extends Migration
{
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('capacity')->default(0);
            $table->string('location')->nullable();
            $table->enum('status', ['available', 'maintenance', 'closed'])->default('available');
            $table->string('color')->default('#14A2BA');
            $table->timestamps();
        });

        // Insert default rooms
        DB::table('rooms')->insert([
            [
                'name' => 'Meranti',
                'description' => 'Ruang rapat Meranti dengan kapasitas 20 orang',
                'capacity' => 20,
                'location' => 'Lantai 2',
                'color' => '#14A2BA',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Rupat',
                'description' => 'Ruang rapat Rupat dengan kapasitas 15 orang',
                'capacity' => 15,
                'location' => 'Lantai 1',
                'color' => '#0b5c75',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};