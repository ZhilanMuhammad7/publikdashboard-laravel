<?php

use App\Http\Controllers\Admin\AdditionalInfoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\GangguanController;
use App\Http\Controllers\Admin\StatusController;
use App\Http\Controllers\Admin\DocumentationRoomController;
use App\Http\Controllers\Admin\DokumentasiKinerjaController;
use App\Http\Controllers\Admin\RoomBookingController;
use App\Http\Controllers\Admin\RoomManagementController;
use App\Http\Controllers\Admin\StatisticSettingController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleReservationController;
use App\Http\Controllers\Admin\WellbeingController;
use App\Http\Controllers\PublicRoomBookingController;
// use App\Models\DokumentasiKinerja;

Route::get('/test-login', function () {
    $credentials = ['username' => 'admin', 'password' => 'up3dumai'];
    
    if (Auth::attempt($credentials)) {
        return "BERHASIL! Database dan Hash Password sudah cocok.";
    } else {
        return "GAGAL! Username tidak ditemukan atau Password Hash tidak cocok.";
    }
});

// Public routes
Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index'])->name('home');
Route::get('/motivation/quote', [\App\Http\Controllers\DashboardController::class, 'getMotivationQuote'])->name('motivation.quote');

// Public room booking (no auth)
Route::get('/booking/create', [PublicRoomBookingController::class, 'create'])->name('public.booking.create');
Route::post('/booking', [PublicRoomBookingController::class, 'store'])->name('public.booking.store');

// Authentication routes
Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Admin routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Pengumuman routes
    Route::resource('pengumuman', PengumumanController::class);

    // Agenda routes
    Route::resource('agenda', AgendaController::class);

    // Gangguan routes
    Route::resource('gangguan', GangguanController::class);

    // Status routes
    Route::get('status', [StatusController::class, 'index'])->name('status.index');
    Route::post('status/update', [StatusController::class, 'update'])->name('status.update');

    // Documentation rooms routes
    Route::resource('documentation-rooms', DocumentationRoomController::class);

    // Kendaraan
    Route::resource('vehicles', VehicleController::class);

    // Room booking routes
    Route::resource('room-bookings', RoomBookingController::class);
    Route::get('room-bookings/calendar', [RoomBookingController::class, 'calendar'])->name('room-bookings.calendar');
    Route::get('room-bookings/available-slots', [RoomBookingController::class, 'getAvailableSlots'])->name('room-bookings.available-slots');
    Route::get('room-bookings/history', [RoomBookingController::class, 'history'])->name('room-bookings.history');
    Route::put('room-bookings/{roomBooking}/approve', [RoomBookingController::class, 'approve'])->name('room-bookings.approve');
    Route::put('room-bookings/{roomBooking}/reject', [RoomBookingController::class, 'reject'])->name('room-bookings.reject');

    // Vehicle Reservation routes
    Route::get('vehicle-reservations/calendar', [VehicleReservationController::class, 'calendar'])->name('vehicle-reservations.calendar');
    Route::put('vehicle-reservations/{vehicleReservation}/approve', [VehicleReservationController::class, 'approve'])->name('vehicle-reservations.approve');
    Route::put('vehicle-reservations/{vehicleReservation}/reject', [VehicleReservationController::class, 'reject'])->name('vehicle-reservations.reject');
    Route::put('vehicle-reservations/{vehicleReservation}/complete', [VehicleReservationController::class, 'markAsCompleted'])->name('vehicle-reservations.complete');
    Route::resource('vehicle-reservations', VehicleReservationController::class);

    //statistics
    Route::get('statistics', [StatisticSettingController::class, 'index'])->name('statistics.index');
    Route::put('statistics', [StatisticSettingController::class, 'update'])->name('statistics.update');

    //additional info
    Route::resource('additional-infos', AdditionalInfoController::class);

    //ruang rapat
    Route::get('rooms', [RoomManagementController::class, 'index'])->name('rooms.index');
    Route::put('rooms/{id}/status', [RoomManagementController::class, 'updateStatus'])->name('rooms.updateStatus');

    //wellbeing
    Route::resource('wellbeings', WellbeingController::class);

    //dokumentasi_kinerja
    Route::resource('dokumentasi_kinerjas', DokumentasiKinerjaController::class);
});
