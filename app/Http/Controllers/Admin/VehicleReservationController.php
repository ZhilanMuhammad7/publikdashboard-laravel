<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleReservationRequest;
use App\Http\Requests\UpdateVehicleReservationRequest;
use App\Mail\NewVehicleBookingNotification;
use App\Models\Vehicle;
use App\Models\VehicleReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VehicleReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = VehicleReservation::with('vehicle')
            ->where('approval_status', '!=', 'Disetujui')
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        $history = VehicleReservation::with('vehicle')
            ->where('approval_status', 'Disetujui')
            ->orderBy('start_time', 'desc')
            ->paginate(10, ['*'], 'history_page');

        return view('admin.vehicle-reservations.index', compact('reservations', 'history'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicles = Vehicle::where('status', 'Tersedia')->get();
        $borrowers = VehicleReservation::select('borrower_name')->distinct()->get();

        return view('admin.vehicle-reservations.create', compact('vehicles', 'borrowers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleReservationRequest $request)
    {
        $overlap = VehicleReservation::where('vehicle_id', $request->vehicle_id)
            ->where('approval_status', 'Approved')
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('start_time', '<=', $request->end_time ?? '2099-12-31 23:59:59')
                        ->where(function ($q2) use ($request) {
                            $q2->whereNull('end_time')
                                ->orWhere('end_time', '>=', $request->start_time);
                        });
                });
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Kendaraan sudah dibooking atau sedang dipakai pada rentang waktu tersebut.');
        }

        $data = $request->all();
        $data['approval_status'] = $request->approval_status ?? 'Pending';

        $reservation = VehicleReservation::create($data);

        try {
            Mail::to('andhikars@gmail.com')->send(new NewVehicleBookingNotification($reservation));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email notifikasi peminjaman kendaraan: ' . $e->getMessage());
        }

        return redirect()->route('admin.vehicle-reservations.index')
            ->with('success', 'Pengajuan peminjaman kendaraan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VehicleReservation $vehicleReservation)
    {
        return view('admin.vehicle-reservations.show', compact('vehicleReservation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleReservation $vehicleReservation)
    {
        $vehicles = Vehicle::where('status', 'Available')->get();
        $borrowers = VehicleReservation::select('borrower_name')->distinct()->get();

        return view('admin.vehicle-reservations.edit', compact('vehicleReservation', 'vehicles', 'borrowers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleReservationRequest $request, VehicleReservation $vehicleReservation)
    {
        $overlap = VehicleReservation::where('vehicle_id', $request->vehicle_id)
            ->where('id', '!=', $vehicleReservation->id)
            ->where('approval_status', 'Disetujui')
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('start_time', '<=', $request->end_time ?? '2099-12-31 23:59:59')
                        ->where(function ($q2) use ($request) {
                            $q2->whereNull('end_time')
                                ->orWhere('end_time', '>=', $request->start_time);
                        });
                });
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Kendaraan sudah dibooking atau sedang dipakai pada rentang waktu tersebut.');
        }

        $data = $request->validated();

        if ($data['approval_status'] == 'Selesai' && empty($data['end_time'])) {
            $data['end_time'] = now();
        }

        $vehicleReservation->update($data);

        return redirect()->route('admin.vehicle-reservations.index')
            ->with('success', 'Data peminjaman kendaraan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleReservation $vehicleReservation)
    {
        $vehicleReservation->delete();
        return redirect()->route('admin.vehicle-reservations.index')
            ->with('success', 'Riwayat peminjaman kendaraan berhasil dihapus.');
    }

    /**
     * Approve peminjaman kendaraan.
     */
    public function approve(VehicleReservation $vehicleReservation)
    {
        $overlap = VehicleReservation::where('vehicle_id', $vehicleReservation->vehicle_id)
            ->where('id', '!=', $vehicleReservation->id)
            ->where('approval_status', 'Disetujui')
            ->where(function ($query) use ($vehicleReservation) {
                $query->where(function ($q) use ($vehicleReservation) {
                    $q->where('start_time', '<=', $vehicleReservation->end_time ?? '2099-12-31 23:59:59')
                        ->where(function ($q2) use ($vehicleReservation) {
                            $q2->whereNull('end_time')
                                ->orWhere('end_time', '>=', $vehicleReservation->start_time);
                        });
                });
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Tidak dapat menyetujui, kendaraan sudah dipakai/dibooking pada jadwal tersebut.');
        }

        $vehicleReservation->update(['approval_status' => 'Disetujui']);
        $vehicleReservation->vehicle()->update(['status' => 'Dipinjam']);

        return back()->with('success', 'Peminjaman kendaraan disetujui.');
    }

    /**
     * Reject peminjaman kendaraan.
     */
    public function reject(Request $request, VehicleReservation $vehicleReservation)
    {
        $vehicleReservation->update([
            'approval_status' => 'Ditolak',
            'admin_notes' => $request->admin_notes ?? 'Ditolak oleh Admin'
        ]);

        return back()->with('success', 'Peminjaman kendaraan ditolak.');
    }

    /**
     * Tandai kendaraan yang sudah dikembalikan.
     */
    public function markAsCompleted(VehicleReservation $vehicleReservation)
    {
        $vehicleReservation->update([
            'approval_status' => 'Selesai',
            'end_time' => $vehicleReservation->end_time ?? now()
        ]);

        $vehicleReservation->vehicle()->update(['status' => 'Tersedia']);
        return back()->with('success', 'Kendaraan telah dikembalikan dan status selesai.');
    }

    /**
     * Kalender reservasi.
     */
    public function calendar()
    {
        $reservations = VehicleReservation::with('vehicle')
            ->where('approval_status', 'Disetujui')
            ->orderBy('start_time')
            ->get();

        return view('admin.vehicle-reservations.calendar', compact('reservations'));
    }
}
