<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlannedVehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'planned_date',
        'time_slot',
    ];

    /**
     * Get the vehicle that owns the planned vehicle.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
