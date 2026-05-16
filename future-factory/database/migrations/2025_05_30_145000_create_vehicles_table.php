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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id(); // Unieke ID voor elk voertuig

            // Naam van het voertuig, bijv. "futureama model ZED"
            // Dit kan uniek zijn, omdat het een specifieke samenstelling betreft
            $table->string('name')->unique();

            // Voeg de 'customer_name' kolom toe
            // Zorg ervoor dat deze nullable is als het optioneel is, anders 'not null' en misschien een default waarde.
            $table->string('customer_name')->nullable();

            // Optionele koppeling naar de gebruiker (monteur/klant) die de samenstelling heeft gemaakt/aangevraagd
            // foreignIdFor('user_id') maakt automatisch een foreign key constraint naar de 'id' van de 'users' tabel
            // nullable() omdat een voertuig wellicht ook intern kan worden samengesteld zonder directe user_id
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // De totaalprijs van de samenstelling, berekend uit de modules
            $table->decimal('total_cost', 12, 2)->default(0.00); // Groter bereik voor totaalprijs

            // Status van het voertuig voor klanten (bijv. in productie, gereed voor levering, geleverd)
            // Dit kan later worden bijgewerkt door de planner/robot voortgang
            $table->enum('status', ['samengesteld', 'in_productie', 'gereed_voor_levering', 'geleverd'])->default('samengesteld');

            // Tijdstempels voor aanmaak en laatste update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
