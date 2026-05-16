<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;

    /**
     * De naam van de tabel als deze afwijkt van de conventie (Planning -> plannings).
     */
    protected $table = 'planning';

    /**
     * De attributen die mass assignable zijn.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vehicle_id',
        'module_id',
        'robot_id',
        'start_datetime',
        'end_datetime',
        'status',
    ];

    /**
     * De attributen die gecast moeten worden.
     * Belangrijk voor datum/tijd kolommen.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'status' => 'string', // Of 'enum' indien Laravel 11.x dit ondersteunt in casts
    ];

    /**
     * Haal het voertuig op dat bij deze planning hoort.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Haal de module op die bij deze planning hoort.
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Haal de robot op die deze planning uitvoert.
     */
    public function robot()
    {
        return $this->belongsTo(Robot::class);
    }
}