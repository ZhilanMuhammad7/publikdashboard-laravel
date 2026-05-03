<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'borrower_name',
        'start_time',
        'end_time',
        'purpose',
        'approval_status',
        'admin_notes'
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
