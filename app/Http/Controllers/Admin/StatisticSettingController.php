<?php
// app/Http/Controllers/Admin/StatisticSettingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StatisticOverride;
use Illuminate\Http\Request;

class StatisticSettingController extends Controller
{
    /**
     * Nampilin halaman setting statistik
     */
    public function index()
    {
        // Ambil semua setting dari DB
        $settings = StatisticOverride::all();

        // Asumsi lo punya layout admin di 'layouts.admin'
        // Ganti 'admin.statistics.index' kalo path lo beda
        return view('admin.statistics.index', compact('settings'));
    }

    /**
     * Update setting statistik
     */
    public function update(Request $request)
    {
        // Validasi simpel
        $request->validate([
            'stats' => 'required|array',
            'stats.*.value' => 'nullable|string|max:100', // Angka manualnya
            'stats.*.active' => 'nullable|string', // Checkbox 'on'
        ]);

        // Loop tiap setting yang dikirim dari form
        foreach ($request->stats as $key => $data) {
            $stat = StatisticOverride::where('key', $key)->first();
            if ($stat) {
                $stat->update([
                    'override_value' => $data['value'],
                    // Kalo checkbox 'active' dicentang, 'isset' bakal true
                    'is_active' => isset($data['active']) ? true : false,
                ]);
            }
        }

        return back()->with('success', 'Pengaturan statistik berhasil diperbarui!');
    }
}
