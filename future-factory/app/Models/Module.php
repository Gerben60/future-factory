<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // <-- Importeer BelongsToMany voor de nieuwe relaties
use Illuminate\Database\Eloquent\SoftDeletes; // <-- Importeer SoftDeletes voor soft deletes

class Module extends Model
{
    use HasFactory, SoftDeletes; // <-- Gebruik SoftDeletes trait

    /**
     * De attributen die mass assignable zijn.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'description',
        'assembly_time_blocks',
        'cost',
        'image_path',
        // 'status', // Overweeg om 'status' hier toe te voegen als een module zelf een status kan hebben (niet alleen op vehicle_module pivot)
    ];

    /**
     * De attributen die gecast moeten worden naar native types.
     * De 'description' kolom wordt naar een array gecast,
     * wat handig is voor de JSONB data.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'description' => 'array', // Cast JSONB naar PHP array
        'cost' => 'decimal:2', // Zorgt ervoor dat kosten altijd als float met 2 decimalen worden opgehaald
        'assembly_time_blocks' => 'integer',
    ];

    // Relatie: Een module kan gekoppeld zijn aan meerdere voertuigen
    public function vehicles(): BelongsToMany
    {
        // 'withPivot('order')' zorgt ervoor dat de 'order' kolom van de pivot-tabel beschikbaar is
        // 'withTimestamps()' zorgt ervoor dat 'created_at' en 'updated_at' op de pivot-tabel worden beheerd
        return $this->belongsToMany(Vehicle::class)->withPivot('order')->withTimestamps();
    }

    /**
     * NIEUW: Relatie om modules op te halen waarvan deze module afhankelijk is.
     * Bijv. een 'Motor' dependsOn een 'Chassis'.
     */
    public function dependsOn(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_dependencies', 'module_id', 'depends_on_module_id');
    }

    /**
     * NIEUW: Relatie om modules op te halen die afhankelijk zijn van deze module.
     * Bijv. een 'Chassis' heeft 'Motor' als dependent.
     */
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_dependencies', 'depends_on_module_id', 'module_id');
    }
}