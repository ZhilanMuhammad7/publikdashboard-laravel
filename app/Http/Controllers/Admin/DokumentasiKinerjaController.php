<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumentasiKinerja;       // Sudah benar
use App\Models\DokumentasiKinerjaImage;   // Sudah benar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// 🔥 GANTI NAMA CONTROLLER
class DokumentasiKinerjaController extends Controller
{
    // Variabel folder storage dan nama route dasar
    private $storageFolder = 'dokumentasi_kinerja';
    private $viewBase = 'dokumentasi_kinerja'; // Nama folder view
    private $routeBase = 'admin.dokumentasi_kinerjas'; // Nama route resource

    public function index()
    {
        $infos = DokumentasiKinerja::with('images')->latest()->paginate(10);
        return view('admin.' . $this->viewBase . '.index', compact('infos'));
    }

    public function create()
    {
        return view('admin.' . $this->viewBase . '.create');
    }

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

        $info = DokumentasiKinerja::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store($this->storageFolder, 'public');
                $info->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route($this->routeBase . '.index')
            ->with('success', 'Dokumentasi kinerja berhasil dibuat.');
    }

    public function edit(DokumentasiKinerja $dokumentasi_kinerja)
    {
        $dokumentasi_kinerja->load('images');
        return view('admin.' . $this->viewBase . '.edit', compact('dokumentasi_kinerja'));
    }

    public function update(Request $request, DokumentasiKinerja $dokumentasi_kinerja)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:dokumentasi_kerjas_images,id',
            'is_active' => 'nullable',
        ]);

        $data = $request->except('images', 'delete_images');
        $data['is_active'] = $request->has('is_active');

        $dokumentasi_kinerja->update($data);

        if ($request->has('delete_images')) {
            $imagesToDelete = DokumentasiKinerjaImage::whereIn('id', $request->input('delete_images'))
                ->where('dokumentasi_kerja_id', $dokumentasi_kinerja->id) // 🔥 GANTI FOREIGN KEY
                ->get();

            foreach ($imagesToDelete as $image) {
                // getRawOriginal digunakan karena image_path sudah diakses oleh Accessor (getImageUrlAttribute)
                Storage::disk('public')->delete($image->getRawOriginal('image_path'));
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store($this->storageFolder, 'public');
                $dokumentasi_kinerja->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route($this->routeBase . '.index')
            ->with('success', 'Dokumentasi kinerja berhasil diperbarui.');
    }

    public function destroy(DokumentasiKinerja $dokumentasi_kinerja)
    {
        $dokumentasi_kinerja->delete();
        return redirect()->route($this->routeBase . '.index')
            ->with('success', 'Dokumentasi kinerja berhasil dihapus.');
    }
}
