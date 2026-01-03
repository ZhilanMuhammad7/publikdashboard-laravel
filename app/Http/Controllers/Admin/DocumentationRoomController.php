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
        // GANTI VALIDASI INI
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            // 'gambar' -> ganti jadi 'media_file' biar jelas (tapi di form tetep 'gambar' gapapa)
            // Naikkin limitnya buat video, misal 20MB (20480 KB)
            'gambar' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,webm,ogg,mpeg|max:102400',
            'urutan' => 'required|integer|min:0',
            'aktif' => 'nullable'
        ]);

        $data = $validated;
        $data['aktif'] = $request->boolean('aktif');

        // GANTI LOGIC UPLOAD INI
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $mime = $file->getMimeType();

            // Deteksi tipe file
            $type = str_starts_with($mime, 'image/') ? 'image' : 'video';

            $path = $file->store('documentation-rooms', 'public');

            $data['gambar_url'] = $path; // <-- Nama kolom DB lo
            $data['media_type'] = $type; // <-- Kolom BARU
        }

        unset($data['gambar']); // 'gambar' itu nama input, gak perlu ke DB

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

        // GANTI VALIDASI INI
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            // 'gambar' jadi nullable & tambahin mimes video
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,webm,ogg,mpeg|max:50480',
            'urutan' => 'required|integer|min:0',
            'aktif' => 'nullable'
        ]);

        $data = $validated;
        $data['aktif'] = $request->boolean('aktif');

        // GANTI LOGIC UPLOAD INI
        if ($request->hasFile('gambar')) {
            // 1. Hapus file lama (kalo ada)
            if ($room->gambar_url && Storage::disk('public')->exists($room->gambar_url)) {
                Storage::disk('public')->delete($room->gambar_url);
            }

            // 2. Upload file baru & deteksi tipe
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $type = str_starts_with($mime, 'image/') ? 'image' : 'video';

            $path = $file->store('documentation-rooms', 'public');

            $data['gambar_url'] = $path; // Update path
            $data['media_type'] = $type; // Update type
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
