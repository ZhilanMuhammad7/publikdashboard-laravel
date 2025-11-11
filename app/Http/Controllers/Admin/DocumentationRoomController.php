<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentationRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = DocumentationRoom::orderBy('urutan')->get();
        return view('admin.documentation-rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.documentation-rooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Ganti 'gambar_url' jadi 'gambar'
            'urutan' => 'required|integer|min:0',
            'aktif' => 'nullable' // Ganti ke nullable biar gampang di-handle
        ]);

        $data = $validated;
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            // Simpan file ke 'storage/app/public/documentation-rooms'
            // $path akan berisi 'documentation-rooms/namafile.jpg'
            $path = $request->file('gambar')->store('documentation-rooms', 'public');
            $data['gambar_url'] = $path; // Simpan path-nya ke 'gambar_url' di DB
        }

        unset($data['gambar']);

        DocumentationRoom::create($data);

        return redirect()->route('admin.documentation-rooms.index')
            ->with('success', 'Ruang dokumentasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $room = DocumentationRoom::findOrFail($id);
        return view('admin.documentation-rooms.edit', compact('room'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $room = DocumentationRoom::findOrFail($id);

        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 'gambar' jadi nullable (gak wajib)
            'urutan' => 'required|integer|min:0',
            'aktif' => 'nullable'
        ]);

        $data = $validated;
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            // 1. Hapus file lama (kalo ada)
            if ($room->gambar_url && Storage::disk('public')->exists($room->gambar_url)) {
                Storage::disk('public')->delete($room->gambar_url);
            }

            // 2. Upload file baru
            $path = $request->file('gambar')->store('documentation-rooms', 'public');
            $data['gambar_url'] = $path; // Update path di data
        }

        unset($data['gambar']);

        $room->update($data);

        return redirect()->route('admin.documentation-rooms.index')
            ->with('success', 'Ruang dokumentasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $room = DocumentationRoom::findOrFail($id);

        if ($room->gambar_url && Storage::disk('public')->exists($room->gambar_url)) {
            Storage::disk('public')->delete($room->gambar_url);
        }
        $room->delete();

        return redirect()->route('admin.documentation-rooms.index')
            ->with('success', 'Ruang dokumentasi berhasil dihapus');
    }
}
