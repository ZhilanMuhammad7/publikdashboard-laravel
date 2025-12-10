<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'booked_by',
        'title',
        'consumption',
        'kebutuhan',
        'bidang',
        'jumlah_orang',
        'description',
        'start_time',
        'end_time',
        'status',
        'notes'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'jumlah_orang' => 'integer',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }



    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('start_time', today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>=', now());
    }

    public function getDurationAttribute()
    {
        return $this->start_time->diffInMinutes($this->end_time);
    }

    public function isCurrent()
    {
        $now = now();
        return $now->between($this->start_time, $this->end_time);
    }
}
