<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdditionalInfo;
use App\Models\AdditionalInfoImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdditionalInfoController extends Controller
{
    // ... index() dan create() nggak berubah ...

    public function index()
    {
        $infos = AdditionalInfo::with('images')->latest()->paginate(10);
        return view('admin.additional-infos.index', compact('infos'));
    }

    public function create()
    {
        return view('admin.additional-infos.create');
    }

    // UBAH METHOD STORE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable',
        ]);

        $data = $request->except('images');
        $data['is_active'] = $request->has('is_active');

        $info = AdditionalInfo::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('additional-infos', 'public');
                $info->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil dibuat.');
    }

    // ... edit() nggak berubah ...
    public function edit(AdditionalInfo $additionalInfo)
    {
        // Load relasi images biar $additionalInfo->images ada di form
        $additionalInfo->load('images');
        return view('admin.additional-infos.edit', compact('additionalInfo'));
    }

    // UBAH METHOD UPDATE
    public function update(Request $request, AdditionalInfo $additionalInfo)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'delete_images' => 'nullable|array', // Validasi checkbox hapus
            'delete_images.*' => 'integer|exists:additional_info_images,id', // Tiap item harus ada di DB
            'is_active' => 'nullable',
        ]);

        $data = $request->except('images', 'delete_images');
        $data['is_active'] = $request->has('is_active');

        // 1. Update info utamanya
        $additionalInfo->update($data);

        // 2. Handle Hapus Gambar (Yang dicentang)
        if ($request->has('delete_images')) {
            $imagesToDelete = AdditionalInfoImage::whereIn('id', $request->input('delete_images'))
                ->where('additional_info_id', $additionalInfo->id) // Security check
                ->get();

            foreach ($imagesToDelete as $image) {
                // Hapus file dari storage
                // $image->image_path aman di sini karena kita udah ganti nama accessor
                Storage::disk('public')->delete($image->image_path);
                // Hapus record dari DB
                $image->delete();
            }
        }

        // 3. Handle Upload Gambar Baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('additional-infos', 'public');
                $additionalInfo->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil diperbarui.');
    }

    // UBAH METHOD DESTROY
    public function destroy(AdditionalInfo $additionalInfo)
    {
        // Logic hapus file udah di-handle otomatis pake 'boot()' method di Model.
        // Jadi kita tinggal hapus datanya aja.
        $additionalInfo->delete();

        return redirect()->route('admin.additional-infos.index')
            ->with('success', 'Info tambahan berhasil dihapus.');
    }
}
