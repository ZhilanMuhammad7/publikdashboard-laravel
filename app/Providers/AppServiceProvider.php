<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Import Facade View
use App\Models\RoomBooking;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Paginator::useBootstrap(); // (Opsional: Jika Anda pakai pagination bootstrap)

        // LOGIKA NOTIFIKASI SIDEBAR
        // Menggunakan closure composer ('*' artinya variabel ini ada di SEMUA view)
        // Agar lebih performant, ganti '*' dengan nama file view sidebar Anda, misal: 'layouts.partials.sidebar'
        View::composer('*', function ($view) {
            $pendingRoomBookings = RoomBooking::where('status', 'pending')->count();

            $view->with('pendingRoomBookings', $pendingRoomBookings);
        });
    }
}
