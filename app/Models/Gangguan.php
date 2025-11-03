<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gangguan extends Model
{
    protected $table = 'gangguan';
    public $timestamps = false;
    protected $fillable = ['tanggal', 'lokasi', 'deskripsi', 'status'];
    protected $casts = ['tanggal' => 'date'];
}
