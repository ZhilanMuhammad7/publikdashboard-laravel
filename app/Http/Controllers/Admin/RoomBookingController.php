<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomBooking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewBookingNotification;
use Illuminate\Support\Facades\Log;

class RoomBookingController extends Controller
{
    public function index()
    {
        // Show non-approved bookings (pending, rejected, cancelled)
        $bookings = RoomBooking::with('room')
            ->where('status', '!=', 'approved')
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        // History: approved bookings
        $history = RoomBooking::with('room')
            ->where('status', 'approved')
            ->orderBy('start_time', 'desc')
            ->paginate(10, ['*'], 'history_page');

        return view('admin.room-bookings.index', compact('bookings', 'history'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('admin.room-bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booked_by' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'consumption' => 'nullable|array',
            'consumption.*' => 'string',
            'description' => 'nullable|string',
            'start_time' => 'required|date|after_or_equal:"-5 minutes"',
            'end_time' => 'required|date|after:start_time',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected,cancelled'
        ]);

        // Check for overlapping bookings
        $overlap = RoomBooking::where('room_id', $request->room_id)
            ->where('status', 'approved')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Ruangan sudah dipinjam pada waktu tersebut.');
        }

        $data = $request->all();
        // Konversi Array ke String
        $data['consumption'] = isset($request->consumption) ? implode(', ', $request->consumption) : null;

        $booking = RoomBooking::create($data);

        try {
            Mail::to('zhilanmuhammad11@gmail.com')->send(new NewBookingNotification($booking));
        } catch (\Exception $e) {
            // Log error jika email gagal, tapi biarkan proses berlanjut
            Log::error('Gagal mengirim email notifikasi: ' . $e->getMessage());
        }

        return redirect()->route('admin.room-bookings.index')
            ->with('success', 'Peminjaman ruangan berhasil ditambahkan.');
    }

    public function show(RoomBooking $roomBooking)
    {
        return view('admin.room-bookings.show', compact('roomBooking'));
    }

    public function edit(RoomBooking $roomBooking)
    {
        $rooms = Room::where('status', 'available')->get();
        return view('admin.room-bookings.edit', compact('roomBooking', 'rooms'));
    }

    public function update(Request $request, RoomBooking $roomBooking)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booked_by' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'consumption' => 'nullable|array',
            'consumption.*' => 'string',
            'kebutuhan' => 'nullable|string|max:150',
            'bidang' => 'nullable|string|max:150',
            'jumlah_orang' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected,cancelled'
        ]);

        // Check for overlapping bookings, excluding current booking
        $overlap = RoomBooking::where('room_id', $request->room_id)
            ->where('id', '!=', $roomBooking->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Ruangan sudah dipinjam pada waktu tersebut.');
        }

        $data = $request->all();
        $data['consumption'] = isset($request->consumption) ? implode(', ', $request->consumption) : null;

        $roomBooking->update($data);

        return redirect()->route('admin.room-bookings.index')
            ->with('success', 'Peminjaman ruangan berhasil diperbarui.');
    }

    public function approve(RoomBooking $roomBooking)
    {
        // Overlap check at approval time
        $overlap = RoomBooking::where('room_id', $roomBooking->room_id)
            ->where('id', '!=', $roomBooking->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($roomBooking) {
                $query->whereBetween('start_time', [$roomBooking->start_time, $roomBooking->end_time])
                    ->orWhereBetween('end_time', [$roomBooking->start_time, $roomBooking->end_time])
                    ->orWhere(function ($q) use ($roomBooking) {
                        $q->where('start_time', '<=', $roomBooking->start_time)
                            ->where('end_time', '>=', $roomBooking->end_time);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Tidak dapat menyetujui, jadwal bentrok dengan yang sudah disetujui.');
        }

        $roomBooking->update(['status' => 'approved']);

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(RoomBooking $roomBooking)
    {
        $roomBooking->update(['status' => 'rejected']);
        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function destroy(RoomBooking $roomBooking)
    {
        $roomBooking->delete();

        return redirect()->route('admin.room-bookings.index')
            ->with('success', 'Peminjaman ruangan berhasil dihapus.');
    }

    public function calendar()
    {
        $bookings = RoomBooking::with('room')
            ->where('status', 'approved')
            ->orderBy('start_time')
            ->get();

        return view('admin.room-bookings.calendar', compact('bookings'));
    }

    public function history()
    {
        $bookings = RoomBooking::with('room')
            ->where('status', 'approved')
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('admin.room-bookings.history', compact('bookings'));
    }

    public function availableSlots(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
        ]);

        $date = $request->date;
        $roomId = $request->room_id;

        // Get existing bookings for the room on the selected date
        $bookings = RoomBooking::where('room_id', $roomId)
            ->where('status', 'approved')
            ->whereDate('start_time', $date)
            ->orderBy('start_time')
            ->get();

        // Generate available time slots (8 AM to 5 PM)
        $availableSlots = [];
        $startHour = 8;
        $endHour = 17;
        $slotDuration = 60; // 1 hour slots

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $slotStart = $date . ' ' . str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00:00';
            $slotEnd = $date . ' ' . str_pad($hour + 1, 2, '0', STR_PAD_LEFT) . ':00:00';

            // Check if this slot is available
            $isAvailable = true;
            foreach ($bookings as $booking) {
                if (($slotStart >= $booking->start_time && $slotStart < $booking->end_time) ||
                    ($slotEnd > $booking->start_time && $slotEnd <= $booking->end_time)
                ) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $availableSlots[] = [
                    'start' => date('H:i', strtotime($slotStart)),
                    'end' => date('H:i', strtotime($slotEnd)),
                ];
            }
        }

        return response()->json($availableSlots);
    }
}
