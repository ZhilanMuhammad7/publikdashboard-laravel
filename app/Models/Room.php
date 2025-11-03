<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'location',
        'status',
        'color'
    ];

    public function bookings()
    {
        return $this->hasMany(RoomBooking::class);
    }

    public function isAvailable($start_time, $end_time)
    {
        return !$this->bookings()
            ->where('status', 'approved')
            ->where(function ($query) use ($start_time, $end_time) {
                $query->whereBetween('start_time', [$start_time, $end_time])
                      ->orWhereBetween('end_time', [$start_time, $end_time])
                      ->orWhere(function ($q) use ($start_time, $end_time) {
                          $q->where('start_time', '<=', $start_time)
                            ->where('end_time', '>=', $end_time);
                      });
            })
            ->exists();
    }
}