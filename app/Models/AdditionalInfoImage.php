<?php

namespace App\Models; // <-- INI YANG DI-FIX

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AdditionalInfoImage extends Model
{
    use HasFactory;

    protected $fillable = ['additional_info_id', 'image_path'];

    // Tambahin ini biar kita bisa manggil 'image_url' di Blade
    protected $appends = ['image_url'];

    public function additionalInfo()
    {
        return $this->belongsTo(AdditionalInfo::class);
    }

    // Accessor buat nampilin URL, bukan path
    // Kita pake 'image_url' (dari $appends)
    public function getImageUrlAttribute()
    {
        // 'image_path' adalah nama kolom di DB
        $path = $this->attributes['image_path'];

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }
        return 'https://placehold.co/400x200?text=Error';
    }
}
