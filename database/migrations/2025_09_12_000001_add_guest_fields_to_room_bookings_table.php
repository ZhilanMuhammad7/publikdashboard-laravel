<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('room_bookings', function (Blueprint $table) {
            $table->string('kebutuhan')->nullable()->after('title');
            $table->string('bidang')->nullable()->after('kebutuhan');
            $table->unsignedInteger('jumlah_orang')->nullable()->after('bidang');
        });
    }

    public function down()
    {
        Schema::table('room_bookings', function (Blueprint $table) {
            $table->dropColumn(['kebutuhan', 'bidang', 'jumlah_orang']);
        });
    }
};
