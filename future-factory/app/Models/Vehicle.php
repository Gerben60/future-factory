<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Vehicle extends Model
{
    use HasFactory;

    /**
     * De attributen die mass assignable zijn.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'user_id',      // Aangenomen dat deze er al is
        'total_cost',   // Aangenomen dat deze er al is
        'status',
        'customer_name', // Deze was eerder in mijn fillable, zorg dat deze ook meegaat
    ];

    /**
     * De attributen die gecast moeten worden.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_cost' => 'decimal:2',
        'status' => 'string', // Of als 'enum' indien Laravel 11.x dit ondersteunt in casts
    ];

    /**
     * Haal de gebruiker op die dit voertuig heeft samengesteld/aangevraagd.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Haal de modules op die bij dit voertuig horen.
     * Dit is een many-to-many relatie via de 'vehicle_module' pivot tabel,
     * inclusief de 'order' en 'status' kolommen.
     */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'vehicle_module')
            ->withPivot('order', 'status')
            ->orderBy('vehicle_module.order')
            ->withTimestamps();
    }

    /**
     * Controleert of alle modules van dit voertuig de status 'completed' hebben.
     *
     * @return bool
     */
    public function getIsCompletedAttribute()
    {
        // Als er geen modules zijn, is het voertuig technisch 'niet voltooid' in deze context,
        // of je kunt het beschouwen als voltooid. Laten we aannemen dat er altijd modules zijn.
        if ($this->modules->isEmpty()) {
            return false; // Of true, afhankelijk van bedrijfslogica voor lege voertuigen.
        }

        // Controleer of alle modules de status 'completed' hebben
        return $this->modules->every(function ($module) {
            return $module->pivot->status === 'completed';
        });
    }

    /**
     * Haal de verwachte opleveringsdatum op.
     * Dit is de planned_date van de PlannedVehicle.
     *
     * @return \Carbon\Carbon|null
     */
    public function getExpectedDeliveryDateAttribute()
    {
        // Aangezien een voertuig maar één keer gepland kan zijn,
        // kunnen we de eerste (en enige) PlannedVehicle relatie gebruiken.
        // Zorg ervoor dat het vehicle de plannedVehicle relatie heeft geladen
        // of laad het hier indien nodig (met risico op N+1 queries).
        // Voor een lijstoverzicht is het beter om deze relatie te eager-loaden.
        if ($this->plannedVehicle) {
            return \Carbon\Carbon::parse($this->plannedVehicle->planned_date);
        }

        return null;
    }

    /**
     * Relatie naar de PlannedVehicle tabel (een voertuig kan 1 geplande entry hebben)
     */
    public function plannedVehicle()
    {
        return $this->hasOne(PlannedVehicle::class);
    }
}