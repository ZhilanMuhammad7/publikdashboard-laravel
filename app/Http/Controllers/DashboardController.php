<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Gangguan;
use App\Models\User;
use App\Models\DocumentationRoom;
use App\Models\Room;
use App\Models\RoomBooking;
use App\Models\StatisticOverride;
use App\Services\MotivationService;
use App\Models\AdditionalInfo;
use App\Models\Wellbeing;
use App\Models\DokumentasiKinerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    private MotivationService $motivationService;

    public function __construct(MotivationService $motivationService)
    {
        $this->motivationService = $motivationService;
    }

    public function index()
    {
        // Ambil data pengumuman, agenda, gangguan, dan documentation room
        $pengumuman = Pengumuman::where('tanggal', '>=', now()->startOfDay()) // <-- TAMBAH INI
            ->orderBy('tanggal', 'asc') // <-- GUE GANTI BIAR URUT
            ->limit(10) // <-- GUE NAIKIN LIMITNYA (biar marquee-nya isi)
            ->get();
        $agenda = Agenda::orderByDesc('tanggal')->limit(5)->get();
        $gangguan = Gangguan::orderByDesc('id')->limit(5)->get();
        $documentationRooms = DocumentationRoom::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        // Get room availability for today
        // L30 (diperbaiki):
        $rooms = Room::whereIn('status', ['available', 'closed', 'maintenance'])->get();
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $roomAvailability = $rooms->map(function ($room) use ($today, $tomorrow) {
            $currentBookings = RoomBooking::where('room_id', $room->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $tomorrow) // Mulai sebelum jam 00:00 besok
                ->where('end_time', '>', $today)     // Selesai setelah jam 00:00 hari ini
                ->orderBy('start_time')
                ->get();

            $now = now();
            $currentBooking = $currentBookings->first(function ($booking) use ($now) {
                return $now->between($booking->start_time, $booking->end_time);
            });
            $isCurrentlyBooked = $currentBooking !== null;

            return [
                'room' => $room,
                'is_currently_booked' => $isCurrentlyBooked,
                'current_booking' => $currentBooking,
                'bookings' => $currentBookings,
                'next_booking' => $currentBookings->firstWhere('start_time', '>', $now)
            ];
        });

        $additionalInfos = AdditionalInfo::with('images') // <-- TAMBAH INI
            ->where('is_active', true)
            ->latest()
            ->take(2)
            ->get();

        $wellbeings = Wellbeing::with('images')
            ->where('is_active', true)
            ->latest()
            ->take(2) // Ambil 2 juga, atau sesuaikan
            ->get();

        $dokumentasiKinerjas = DokumentasiKinerja::with('images') // <-- GANTI MODEL
            ->where('is_active', true)
            ->latest()
            ->take(2) // Ambil 2 aja biar muat di card
            ->get();

        // ===============================================
        // == TAMBAHAN: Ambil data booking untuk card dashboard ==
        // ===============================================
        $todayBookings = RoomBooking::with('room') // Ambil relasi 'room'
            ->where('status', 'approved')
            ->where('end_time', '>', now()) // 1. Tunjukin yang emang belum selesai
            ->where('start_time', '>=', now()->startOfDay()) // 2. TAMBAH INI: Yang mulainya HARI INI (dari jam 00:00) atau nanti
            ->orderBy('start_time', 'asc')   // Urutin dari yg paling pagi
            ->limit(4) // Ambil 4 aja biar gak penuh
            ->get();
        // ===============================================

        // Ambil data terbaru
        $pengumumanTerbaru = Pengumuman::orderByDesc('tanggal')->first();
        $agendaTerbaru = Agenda::orderByDesc('tanggal')->first();

        // Hitung total
        $total_pengumuman = Pengumuman::count();
        $total_agenda = Agenda::count();
        $total_gangguan = Gangguan::where('status', '!=', 'Selesai')->count();
        $total_karyawan = User::count();

        // Cuaca default
        $cuaca = [
            'temp' => '-',
            'desc' => 'Tidak tersedia',
            'icon' => '01d',
            'humidity' => 'N/A',
            'wind' => 'N/A'
        ];

        // Ambil data cuaca dari API OpenWeather
        try {
            $resp = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'q' => 'Dumai,ID',
                'appid' => config('services.openweather.key'),
                'units' => 'metric',
                'lang' => 'id'
            ]);

            if ($resp->ok()) {
                $d = $resp->json();
                $cuaca = [
                    'temp' => round($d['main']['temp']),
                    'desc' => ucfirst($d['weather'][0]['description']),
                    'icon' => $d['weather'][0]['icon'],
                    'humidity' => $d['main']['humidity'],
                    'wind' => $d['wind']['speed'],
                ];
            }
        } catch (\Throwable $e) {
            // Biarkan default
        }

        // Motivasi harian
        $motivasi = $this->motivationService->getRandomMotivation();

        // Deteksi status jaringan
        $network = $this->detectNetworkStatus();
        $connected = $network['connected'] ?? false;
        $nama_jaringan = $network['ssid'] ?? 'Tidak diketahui';
        $kualitas = $network['kualitas'] ?? 'Buruk';
        $ping_ms = $network['ping_ms'] ?? 0;

        $statSettings = StatisticOverride::all()->keyBy('key');

        // 2. Hitung total (otomatis)
        $auto_pengumuman = Pengumuman::count();
        $auto_agenda = Agenda::count();
        $auto_gangguan = Gangguan::where('status', '!=', 'Selesai')->count();
        $auto_karyawan = User::count();

        // 3. Tentukan nilai final (cek override)
        $total_pengumuman = $statSettings['total_pengumuman']->is_active
            ? $statSettings['total_pengumuman']->override_value
            : $auto_pengumuman;

        $total_agenda = $statSettings['total_agenda']->is_active
            ? $statSettings['total_agenda']->override_value
            : $auto_agenda;

        $total_gangguan = $statSettings['total_gangguan']->is_active
            ? $statSettings['total_gangguan']->override_value
            : $auto_gangguan;

        $total_karyawan = $statSettings['total_karyawan']->is_active
            ? $statSettings['total_karyawan']->override_value
            : $auto_karyawan;

        return view('dashboard', compact(
            'pengumuman',
            'agenda',
            'gangguan',
            'pengumumanTerbaru',
            'agendaTerbaru',
            'total_pengumuman',
            'total_agenda',
            'total_gangguan',
            'total_karyawan',
            'cuaca',
            'connected',
            'nama_jaringan',
            'kualitas',
            'ping_ms',
            'motivasi',
            'documentationRooms',
            'roomAvailability',
            'todayBookings',
            'additionalInfos',
            'wellbeings',
            'dokumentasiKinerjas'
        ));
    }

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
                $resp = Http::timeout(3)->get('https://www.google.com/generate_204');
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

    public function getMotivationQuote()
    {
        try {
            $motivation = $this->motivationService->getRandomMotivation();
            return response()->json([
                'quote' => $motivation['quote'],
                'author' => $motivation['author'],
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'quote' => 'Tetap semangat melayani pelanggan dengan sepenuh hati!',
                'author' => 'PLN ULP Dumai',
                'success' => false
            ]);
        }
    }
}
