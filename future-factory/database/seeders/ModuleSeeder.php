<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module; // Importeer het Module model

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Chassis
        Module::create([
            'name' => 'Chassis Nikinella',
            'type' => 'chassis',
            'description' => json_encode(['wheels_count' => 4, 'vehicle_type' => 'personenauto', 'dimensions' => ['length' => 400, 'width' => 186, 'height' => 165]]),
            'assembly_time_blocks' => 1,
            'cost' => 1500.00,
            'image_path' => 'modules/chassis-nikinella.png',
        ]);
        Module::create([
            'name' => 'Chassis Centio',
            'type' => 'chassis',
            'description' => json_encode(['wheels_count' => 2, 'vehicle_type' => 'motorfiets', 'dimensions' => ['length' => 250, 'width' => 80, 'height' => 120]]),
            'assembly_time_blocks' => 1,
            'cost' => 800.00,
            'image_path' => 'modules/chassis-centio.png',
        ]);

        // Aandrijving
        Module::create([
            'name' => 'Aandrijving Waterstof V1',
            'type' => 'aandrijving',
            'description' => json_encode(['power_source' => 'waterstof', 'horsepower' => 138]),
            'assembly_time_blocks' => 1,
            'cost' => 3000.00,
            'image_path' => 'modules/aandrijving-waterstof.png',
        ]);
        Module::create([
            'name' => 'Aandrijving Elektrisch E3',
            'type' => 'aandrijving',
            'description' => json_encode(['power_source' => 'elektrisch', 'horsepower' => 90]),
            'assembly_time_blocks' => 1,
            'cost' => 2500.00,
            'image_path' => 'modules/aandrijving-elektrisch.png',
        ]);

        // Wielen
        Module::create([
            'name' => 'Zomerbanden 15inch',
            'type' => 'wielen',
            'description' => json_encode(['tire_type' => 'zomerband', 'diameter' => 15, 'count' => 4, 'suitable_for_chassis' => ['Chassis Nikinella']]),
            'assembly_time_blocks' => 1,
            'cost' => 400.00,
            'image_path' => 'modules/wielen-zomer.png',
        ]);
        Module::create([
            'name' => 'Motorfietsbanden',
            'type' => 'wielen',
            'description' => json_encode(['tire_type' => 'wegband', 'diameter' => 17, 'count' => 2, 'suitable_for_chassis' => ['Chassis Centio']]),
            'assembly_time_blocks' => 1,
            'cost' => 200.00,
            'image_path' => 'modules/wielen-motor.png',
        ]);

        // Stuur
        Module::create([
            'name' => 'Sportstuur',
            'type' => 'stuur',
            'description' => json_encode(['special_adaptations' => null, 'shape' => 'sport']),
            'assembly_time_blocks' => 1,
            'cost' => 150.00,
            'image_path' => 'modules/stuur-sport.png',
        ]);
        Module::create([
            'name' => 'Motorstuur standaard',
            'type' => 'stuur',
            'description' => json_encode(['special_adaptations' => null, 'shape' => 'motorfiets']),
            'assembly_time_blocks' => 1,
            'cost' => 100.00,
            'image_path' => 'modules/stuur-motor.png',
        ]);

        // Stoelen/Zadel
        Module::create([
            'name' => 'Luxe stoelen (5x)',
            'type' => 'stoelen_zadel',
            'description' => json_encode(['count' => 5, 'upholstery' => 'leer']),
            'assembly_time_blocks' => 1,
            'cost' => 750.00,
            'image_path' => 'modules/stoelen-luxe.png',
        ]);
        Module::create([
            'name' => 'Motorzadel (1x)',
            'type' => 'stoelen_zadel',
            'description' => json_encode(['count' => 1, 'upholstery' => 'skai']),
            'assembly_time_blocks' => 1,
            'cost' => 120.00,
            'image_path' => 'modules/zadel-motor.png',
        ]);
    }
}
