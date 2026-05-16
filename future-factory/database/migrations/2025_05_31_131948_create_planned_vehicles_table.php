<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('planned_vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade'); // Koppel aan een voertuig
            $table->date('planned_date'); // Datum van de planning
            $table->string('time_slot');  // Tijdslot (bijv. '08:00-10:00')
            $table->timestamps();

            // Voeg een unieke constraint toe om te voorkomen dat hetzelfde voertuig meerdere keren
            // op hetzelfde tijdslot wordt gepland (optioneel, maar waarschijnlijk gewenst)
            $table->unique(['planned_date', 'time_slot']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planned_vehicles');
    }
};
