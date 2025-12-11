<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewBookingNotification;

class PublicRoomBookingController extends Controller
{
    public function create()
    {
        $rooms = Room::where('status', 'available')->orderBy('name')->get();
        return view('booking.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id' => 'required|exists:rooms,id',
            'booked_by' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'consumption' => 'nullable|array',
            'kebutuhan' => 'nullable|string|max:150',
            'bidang' => 'nullable|string|max:150',
            'jumlah_orang' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $room = Room::findOrFail($request->room_id);
        $start = now()->parse($request->start_time);
        $end = now()->parse($request->end_time);

        if (!$room->isAvailable($start, $end)) {
            return back()
                ->withErrors(['start_time' => 'Waktu tersebut bentrok dengan jadwal yang sudah disetujui.'])
                ->withInput();
        }

        $consumptionString = $request->consumption ? implode(', ', $request->consumption) : null;

        $booking = RoomBooking::create([
            'room_id' => $room->id,
            'booked_by' => $request->booked_by,
            'title' => $request->title,
            'consumption' => $consumptionString,
            'kebutuhan' => $request->kebutuhan,
            'bidang' => $request->bidang,
            'jumlah_orang' => $request->jumlah_orang,
            'description' => $request->description,
            'start_time' => $start,
            'end_time' => $end,
            'status' => 'pending',
            'notes' => null,
        ]);

        try {
            Mail::to('zhilanmuhammad11@gmail.com')->send(new NewBookingNotification($booking));
        } catch (\Exception $e) {
            // Log error agar admin tahu ada masalah email, tapi JANGAN gagalkan proses booking user
            Log::error('Gagal mengirim notifikasi email booking publik: ' . $e->getMessage());
        }

        return redirect()->route('public.booking.create')
            ->with('success', 'Pemesanan berhasil diajukan dan berstatus pending. Menunggu persetujuan admin.');
    }
}
