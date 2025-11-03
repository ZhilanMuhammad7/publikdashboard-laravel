<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MotivationService;

class StatusController extends Controller
{
    private MotivationService $motivationService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(MotivationService $motivationService)
    {
        $this->middleware('auth');
        $this->motivationService = $motivationService;
    }

    /**
     * Display the status page.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Buat object status dengan data default
        $status = (object) [
            'status_aplikasi' => 'online',
            'pesan_status' => 'Aplikasi berjalan normal',
            'info_tambahan' => 'Semua sistem berfungsi dengan baik'
        ];

        return view('admin.status.index', compact('status'));
    }

    /**
     * Update network status manually.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'status_aplikasi' => 'required|in:online,maintenance',
            'pesan_status' => 'nullable|string|max:500',
            'info_tambahan' => 'nullable|string|max:500'
        ]);

        // Simpan data status (bisa disimpan ke database atau cache)
        // Untuk sementara, kita hanya redirect dengan pesan sukses

        return redirect()->route('admin.status.index')
            ->with('success', 'Status aplikasi berhasil diperbarui!');
    }

    /**
     * Detect network status
     *
     * @return array
     */
    private function detectNetworkStatus(): array
    {
        $ssid = 'Tidak diketahui';
        $connected = false;
        $pingMs = 0;
        $kualitas = 'Buruk';

        try {
            if (stripos(PHP_OS, 'WIN') === 0) {
                @exec('netsh wlan show interfaces', $out);
                foreach ($out ?? [] as $line) {
                    if (strpos($line, 'SSID') !== false && strpos($line, 'BSSID') === false) {
                        $parts = explode(':', $line);
                        if (isset($parts[1])) {
                            $ssid = trim($parts[1]);
                            break;
                        }
                    }
                }
                @exec('ping -n 1 8.8.8.8', $pingOut, $status);
            } else {
                $ssid = trim(@shell_exec('iwgetid -r')) ?: 'Tidak diketahui';
                @exec('ping -c 1 -W 2 8.8.8.8', $pingOut, $status);
            }

            $connected = ($status === 0);

            if ($connected) {
                $joined = implode(' ', $pingOut ?? []);
                if (stripos(PHP_OS, 'WIN') === 0) {
                    if (preg_match('/time=(\d+)ms/i', $joined, $m)) {
                        $pingMs = (int)($m[1] ?? 0);
                    }
                } else {
                    if (preg_match('/time=(\d+(?:\.\d+)?)\s*ms/i', $joined, $m)) {
                        $pingMs = (int)round((float)($m[1] ?? 0));
                    }
                }
            }

            if (!$connected) {
                $kualitas = 'Tidak Tersambung';
            } elseif ($pingMs <= 100) {
                $kualitas = 'Baik';
            } elseif ($pingMs <= 300) {
                $kualitas = 'Sedang';
            } else {
                $kualitas = 'Buruk';
            }
        } catch (\Throwable $e) {
            // fallback HTTP-only
            try {
                $start = microtime(true);
                $resp = \Illuminate\Support\Facades\Http::timeout(3)->get('https://www.google.com/generate_204');
                if ($resp->successful()) {
                    $connected = true;
                    $pingMs = (int)round((microtime(true) - $start) * 1000);
                    $kualitas = $pingMs <= 150 ? 'Baik' : 'Buruk';
                    $ssid = 'Internet';
                }
            } catch (\Throwable $e2) {
            }
        }

        return [
            'ssid' => $ssid,
            'connected' => $connected,
            'ping_ms' => $pingMs,
            'kualitas' => $kualitas,
        ];
    }
}
