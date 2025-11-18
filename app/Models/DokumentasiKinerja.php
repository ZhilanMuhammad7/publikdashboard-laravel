<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DokumentasiKinerja extends Model
{
    use HasFactory;
    protected $table = 'dokumentasi_kerjas';
    protected $fillable = [
        'title',
        'description',
        'link_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi: Satu DokumentasiKinerja punya BANYAK Gambar
    public function images()
    {
        return $this->hasMany(DokumentasiKinerjaImage::class, 'dokumentasi_kerja_id');
    }

    // Otomatis hapus file dari storage kalo data dihapus
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($dokumentasikinerja) {
            foreach ($dokumentasikinerja->images as $image) {
                Storage::disk('public')->delete($image->getRawOriginal('image_path'));
            }
        });
    }
}
