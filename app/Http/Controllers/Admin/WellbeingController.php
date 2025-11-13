<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing;          // <-- Ganti
use App\Models\WellbeingImage;    // <-- Ganti
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WellbeingController extends Controller
{
    public function index()
    {
        $infos = Wellbeing::with('images')->latest()->paginate(10); // <-- Ganti
        return view('admin.wellbeings.index', compact('infos')); // <-- Ganti
    }

    public function create()
    {
        return view('admin.wellbeings.create'); // <-- Ganti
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

        $info = Wellbeing::create($data); // <-- Ganti

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('wellbeings', 'public'); // <-- Ganti folder
                $info->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.wellbeings.index') // <-- Ganti
            ->with('success', 'Info wellbeing berhasil dibuat.'); // <-- Ganti
    }

    public function edit(Wellbeing $wellbeing) // <-- Ganti
    {
        $wellbeing->load('images'); // <-- Ganti
        return view('admin.wellbeings.edit', compact('wellbeing')); // <-- Ganti
    }

    public function update(Request $request, Wellbeing $wellbeing) // <-- Ganti
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:wellbeing_images,id', // <-- Ganti
            'is_active' => 'nullable',
        ]);

        $data = $request->except('images', 'delete_images');
        $data['is_active'] = $request->has('is_active');

        $wellbeing->update($data); // <-- Ganti

        if ($request->has('delete_images')) {
            $imagesToDelete = WellbeingImage::whereIn('id', $request->input('delete_images')) // <-- Ganti
                ->where('wellbeing_id', $wellbeing->id) // <-- Ganti
                ->get();

            foreach ($imagesToDelete as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('wellbeings', 'public'); // <-- Ganti folder
                $wellbeing->images()->create(['image_path' => $path]); // <-- Ganti
            }
        }

        return redirect()->route('admin.wellbeings.index') // <-- Ganti
            ->with('success', 'Info wellbeing berhasil diperbarui.'); // <-- Ganti
    }

    public function destroy(Wellbeing $wellbeing) // <-- Ganti
    {
        $wellbeing->delete(); // <-- Ganti
        return redirect()->route('admin.wellbeings.index') // <-- Ganti
            ->with('success', 'Info wellbeing berhasil dihapus.'); // <-- Ganti
    }
}
