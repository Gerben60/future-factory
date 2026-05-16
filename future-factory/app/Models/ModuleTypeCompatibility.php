<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleTypeCompatibility extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_a',
        'type_b',
    ];

    // Je kunt hier eventueel methoden toevoegen om compatibiliteitsregels te zoeken
}
