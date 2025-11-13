<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WellbeingImage extends Model
{
    use HasFactory;

    protected $fillable = ['wellbeing_id', 'image_path'];

    // Bikin virtual attribute 'image_url'
    protected $appends = ['image_url'];

    // Relasi: Satu Gambar punya SATU Wellbeing
    public function wellbeing()
    {
        return $this->belongsTo(Wellbeing::class);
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
