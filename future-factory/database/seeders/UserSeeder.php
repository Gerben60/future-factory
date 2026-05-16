<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Importeer Hash facade
use App\Models\User; // Importeer het User model

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Maak een Admin gebruiker aan (als deze nog niet bestaat)
        User::firstOrCreate(
            ['email' => 'admin@example.com'], // Zoek op email
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Maak een Monteur gebruiker aan
        User::firstOrCreate(
            ['email' => 'monteur@example.com'],
            [
                'name' => 'Monteur User',
                'password' => Hash::make('password'),
                'role' => 'monteur',
            ]
        );

        // Maak een Inkoper gebruiker aan
        User::firstOrCreate(
            ['email' => 'inkoper@example.com'],
            [
                'name' => 'Inkoper User',
                'password' => Hash::make('password'),
                'role' => 'inkoper',
            ]
        );

        // Maak een Planner gebruiker aan
        User::firstOrCreate(
            ['email' => 'planner@example.com'],
            [
                'name' => 'Planner User',
                'password' => Hash::make('password'),
                'role' => 'planner',
            ]
        );

        // Maak enkele Klant gebruikers aan
        User::firstOrCreate(
            ['email' => 'klant1@example.com'],
            [
                'name' => 'Klant Een B.V.',
                'password' => Hash::make('password'),
                'role' => 'klant',
            ]
        );

        User::firstOrCreate(
            ['email' => 'klant2@example.com'],
            [
                'name' => 'De Tweede Klant',
                'password' => Hash::make('password'),
                'role' => 'klant',
            ]
        );

        User::firstOrCreate(
            ['email' => 'klant3@example.com'],
            [
                'name' => 'Drie Musketiers',
                'password' => Hash::make('password'),
                'role' => 'klant',
            ]
        );

        $this->command->info('Testgebruikers (admin, monteur, planner, klanten) zijn aangemaakt of bijgewerkt.');
    }
}
