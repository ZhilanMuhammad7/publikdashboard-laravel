<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentationRoom extends Model
{
    protected $fillable = [
        'nama_ruang',
        'deskripsi',
        'gambar_url',
        'urutan',
        'aktif'
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
