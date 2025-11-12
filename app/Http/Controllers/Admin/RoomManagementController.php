<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room; // Pastiin model Room lo di-use
use Illuminate\Http\Request;

class RoomManagementController extends Controller
{
    /**
     * Nampilin halaman list ruangan buat ganti status.
     */
    public function index()
    {
        // Ambil semua ruangan, urutin aja berdasarkan nama
        $rooms = Room::orderBy('name', 'asc')->get();

        // Ganti 'admin.rooms.index' kalo path lo beda
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Update status ruangan.
     * Kita pake $id aja biar simpel
     */
    public function updateStatus(Request $request, $id)
    {
        // Validasi dulu inputnya
        $request->validate([
            'status' => 'required|in:available,closed,maintenance',
        ]);

        $room = Room::findOrFail($id);

        // Langsung update statusnya
        $room->update([
            'status' => $request->status,
        ]);

        // Balikin ke halaman sebelumnya
        return back()->with('success', 'Status ruangan ' . $room->name . ' berhasil diupdate!');
    }
}