<?php
// database/seeders/StatisticOverrideSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StatisticOverride;

class StatisticOverrideSeeder extends Seeder
{
    public function run(): void
    {
        StatisticOverride::updateOrCreate(
            ['key' => 'total_pengumuman'],
            ['label' => 'Total TAD']
        );
        StatisticOverride::updateOrCreate(
            ['key' => 'total_agenda'],
            ['label' => 'Total CS']
        );
        StatisticOverride::updateOrCreate(
            ['key' => 'total_gangguan'],
            ['label' => 'Total Secirity']
        );
        StatisticOverride::updateOrCreate(
            ['key' => 'total_karyawan'],
            ['label' => 'Total Pegawai']
        );
    }
}
