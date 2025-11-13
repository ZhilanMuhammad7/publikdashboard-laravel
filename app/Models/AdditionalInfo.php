<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; // <-- TAMBAH INI

class AdditionalInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'link_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // TAMBAH RELASI INI
    // Satu "Info" punya "banyak" (hasMany) "Gambar"
    public function images()
    {
        return $this->hasMany(AdditionalInfoImage::class);
    }

    // TAMBAH FUNGSI INI
    // Ini fungsi keren buat otomatis ngapus file pas datanya dihapus
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($info) {
            // Hapus semua file gambar terkait dari storage
            foreach ($info->images as $image) {
                Storage::disk('public')->delete($image->getRawOriginal('image_path'));
            }
            // Record di tabel 'additional_info_images' bakal kehapus otomatis
            // karena kita pake onDelete('cascade') di migrasi.
        });
    }
}
