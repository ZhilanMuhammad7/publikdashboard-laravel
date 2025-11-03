<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentationRoom;
use Illuminate\Http\Request;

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
            'gambar_url' => 'required|url',
            'urutan' => 'required|integer|min:0',
            'aktif' => 'boolean'
        ]);

        DocumentationRoom::create($validated);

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
            'gambar_url' => 'required|url',
            'urutan' => 'required|integer|min:0',
            'aktif' => 'boolean'
        ]);

        $room->update($validated);

        return redirect()->route('admin.documentation-rooms.index')
            ->with('success', 'Ruang dokumentasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $room = DocumentationRoom::findOrFail($id);
        $room->delete();

        return redirect()->route('admin.documentation-rooms.index')
            ->with('success', 'Ruang dokumentasi berhasil dihapus');
    }
}
