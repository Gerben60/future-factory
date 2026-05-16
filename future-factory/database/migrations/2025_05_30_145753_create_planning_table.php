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
        Schema::create('planning', function (Blueprint $table) {
            $table->id(); // Unieke ID voor elke planning entry

            // Foreign key naar het voertuig dat geassembleerd wordt
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            // Foreign key naar de specifieke module die geassembleerd wordt
            $table->foreignId('module_id')->constrained()->onDelete('cascade');

            // Foreign key naar de robot die de assemblage uitvoert
            $table->foreignId('robot_id')->constrained()->onDelete('cascade');

            // Starttijd van het 2-uurs tijdslot
            $table->dateTime('start_datetime');

            // Eindtijd van het 2-uurs tijdslot (start_datetime + 2 uur)
            $table->dateTime('end_datetime');

            // Status van de planning voor deze specifieke module en robot
            $table->enum('status', ['gepland', 'in_productie', 'voltooid', 'geannuleerd'])->default('gepland');

            // Tijdstempels voor aanmaak en laatste update
            $table->timestamps();

            // Optioneel: Unieke constraint om te voorkomen dat dezelfde module door dezelfde robot
            // meerdere keren in precies hetzelfde tijdslot wordt gepland.
            // Dit kan per je specifieke planningslogica worden aangepast.
            // $table->unique(['module_id', 'robot_id', 'start_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planning');
    }
};