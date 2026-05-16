<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Robot; // Importeer het Robot model

class RobotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Robot::create([
            'name' => 'Robot Alpha',
            'specialization' => 'chassis', // Gespecialiseerd in chassis montage
        ]);

        Robot::create([
            'name' => 'Robot Beta',
            'specialization' => 'aandrijving', // Gespecialiseerd in aandrijvingen
        ]);

        Robot::create([
            'name' => 'Robot Gamma',
            'specialization' => 'interieur', // Gespecialiseerd in interieur/wielen
        ]);
    }
}