<?php

// database/seeders/ModuleDependenciesSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module; // Importeer Module
use App\Models\ModuleTypeCompatibility; // Optioneel, afhankelijk of je module types of specifieke modules linkt

class ModuleDependenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Voorbeeld: Stel dat je al modules hebt.
        // Haal modules op basis van hun naam of een unieke identifier.
        // Zorg ervoor dat de namen/types overeenkomen met je data.

        // Module Aandrijving is afhankelijk van Chassis
        $chassis = Module::where('name', 'Standaard Chassis')->first(); // Pas naam aan
        $aandrijving = Module::where('name', 'Elektrische Aandrijving')->first(); // Pas naam aan

        if ($chassis && $aandrijving) {
            // De aandrijving kan pas gemonteerd worden als het chassis voltooid is.
            $aandrijving->dependsOn()->syncWithoutDetaching([$chassis->id]);
        }

        // Voorbeeld: Module Wielen is afhankelijk van Chassis
        $wielen = Module::where('name', 'Sport Velgen')->first(); // Pas naam aan
        if ($chassis && $wielen) {
            $wielen->dependsOn()->syncWithoutDetaching([$chassis->id]);
        }

        // Voorbeeld: Uitlaat is afhankelijk van Motor (of Aandrijving)
        $motor = Module::where('name', 'V8 Motor')->first(); // Pas naam aan
        $uitlaat = Module::where('name', 'Sport Uitlaat')->first(); // Pas naam aan
        if ($motor && $uitlaat) {
            $uitlaat->dependsOn()->syncWithoutDetaching([$motor->id]);
        }


        // Voeg hier meer afhankelijkheden toe.
    }
}
