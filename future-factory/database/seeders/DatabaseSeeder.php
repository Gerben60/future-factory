<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create(); // Optioneel: Maak 10 willekeurige gebruikers aan

        // Roep je eigen seeders aan
        $this->call([
            UserSeeder::class,
            ModuleSeeder::class,
            RobotSeeder::class,
            ModuleTypeCompatibilitySeeder::class,
            ModuleDependenciesSeeder::class,
            // Als je later nog een VehicleSeeder of PlanningSeeder maakt, roep je die hier ook aan.
            // Let op de volgorde: voertuigen en planning kunnen pas geseed worden als users, modules en robots bestaan.
        ]);
    }
}
