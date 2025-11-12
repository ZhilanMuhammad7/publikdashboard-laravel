<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdditionalInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting buat ngurus file

class AdditionalInfoController extends Controller
{
    /**
     * Nampilin daftar info tambahan.
     */
    public function index()
    {
        $infos = AdditionalInfo::latest()->paginate(10);
        return view('admin.additional-infos.index', compact('infos'));
    }

    /**
     * Nampilin form buat bikin info baru.
     */
    public function create()
    {
        return view('admin.additional-infos.create');
    }

    /**
     * Nyimpen info baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Validasi gambar
            'is_active' => 'nullable',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        // Logic Upload Gambar
        if ($request->hasFile('image')) {
            // Simpen di: storage/app/public/additional-infos
            $path = $request->file('image')->store('additional-infos', 'public');
            $data['image_url'] = $path;
        }

        AdditionalInfo::create($data);

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil dibuat.');
    }

    /**
     * Nampilin form buat ngedit info.
     */
    public function edit(AdditionalInfo $additionalInfo)
    {
        // $additionalInfo otomatis diambil dari ID di URL
        return view('admin.additional-infos.edit', compact('additionalInfo'));
    }

    /**
     * Update info di database.
     */
    public function update(Request $request, AdditionalInfo $additionalInfo)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Gak wajib pas update
            'is_active' => 'nullable',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        // Logic Update Gambar (Kalo ada gambar baru)
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama
            if ($additionalInfo->image_url) {
                Storage::disk('public')->delete($additionalInfo->image_url);
            }

            // 2. Upload gambar baru
            $path = $request->file('image')->store('additional-infos', 'public');
            $data['image_url'] = $path;
        }

        $additionalInfo->update($data);

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil diperbarui.');
    }

    /**
     * Hapus info dari database.
     */
    public function destroy(AdditionalInfo $additionalInfo)
    {
        // Hapus gambar dari storage dulu
        if ($additionalInfo->image_url) {
            Storage::disk('public')->delete($additionalInfo->image_url);
        }

        // Hapus data dari database
        $additionalInfo->delete();

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil dihapus.');
    }
}