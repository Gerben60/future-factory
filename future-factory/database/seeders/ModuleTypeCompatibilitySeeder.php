<?php

// database/seeders/ModuleTypeCompatibilitySeeder.php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ModuleTypeCompatibility; // Vergeet niet te importeren!

class ModuleTypeCompatibilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Zorg ervoor dat type_a en type_b ALTIJD ALFABETISCH gesorteerd zijn
        // zoals ook in de controller wordt gedaan voor de lookups.

        ModuleTypeCompatibility::firstOrCreate([
            'type_a' => 'chassis',
            'type_b' => 'aandrijving',
        ]);

        ModuleTypeCompatibility::firstOrCreate([
            'type_a' => 'chassis',
            'type_b' => 'wielen',
        ]);

        // Voeg hier meer regels toe
        // ModuleTypeCompatibility::firstOrCreate([
        //     'type_a' => 'motor',
        //     'type_b' => 'uitlaat',
        // ]);
    }
}
