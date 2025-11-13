<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Wellbeing extends Model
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

    // Relasi: Satu Wellbeing punya BANYAK Gambar
    public function images()
    {
        return $this->hasMany(WellbeingImage::class);
    }

    // Otomatis hapus file dari storage kalo data dihapus
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($wellbeing) {
            foreach ($wellbeing->images as $image) {
                Storage::disk('public')->delete($image->getRawOriginal('image_path'));
            }
        });
    }
}
