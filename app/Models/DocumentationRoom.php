<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DocumentationRoom extends Model
{
    protected $fillable = [
        'nama_ruang',
        'deskripsi',
        'gambar_url',
        'media_type',
        'urutan',
        'aktif'
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function getGambarUrlAttribute($value)
    {
        // Cek kalo $value itu path dan filenya ada di 'storage/app/public'
        if ($value && Storage::disk('public')->exists($value)) {
            // Kembalikan URL lengkapnya
            return Storage::disk('public')->url($value);
        }

        // Cek kalo $value itu UDAH JADI URL (buat data lama lo)
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Kalo gak ada, kasih placeholder
        return 'https://placehold.co/600x400?text=No+Image';
    }
}
