<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class DokumentasiKinerjaImage extends Model
{
    use HasFactory;
    protected $table = 'dokumentasi_kerjas_images';
    protected $fillable = ['dokumentasi_kerja_id', 'image_path'];
    // Bikin virtual attribute 'image_url'
    protected $appends = ['image_url'];

    // Relasi: Satu Gambar punya SATU Wellbeing
    public function dokumentasikinerja()
    {
        return $this->belongsTo(DokumentasiKinerja::class, 'dokumentasi_kerja_id');
    }

    // Accessor buat 'image_url'
    public function getImageUrlAttribute()
    {
        $path = $this->attributes['image_path'];

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }
        return 'https://placehold.co/400x200?text=Error';
    }
}
