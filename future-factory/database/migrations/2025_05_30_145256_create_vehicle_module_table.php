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
        Schema::create('vehicle_module', function (Blueprint $table) {
            // Foreign key naar de 'vehicles' tabel
            // onDelete('cascade') zorgt ervoor dat als een voertuig wordt verwijderd,
            // alle bijbehorende records in de pivot-tabel ook worden verwijderd
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            // Foreign key naar de 'modules' tabel
            // onDelete('cascade') zorgt ervoor dat als een module wordt verwijderd,
            // alle bijbehorende records in de pivot-tabel ook worden verwijderd
            $table->foreignId('module_id')->constrained()->onDelete('cascade');

            // De installatievolgorde van de module in het voertuig
            // Dit is cruciaal voor User Story 8 (afhankelijkheden tussen modules)
            $table->unsignedTinyInteger('order');

            // Samengestelde primary key: een voertuig kan niet dezelfde module meerdere keren hebben
            // en een module kan niet meer dan één keer in een specifiek voertuig voorkomen
            $table->primary(['vehicle_id', 'module_id']);

            // Tijdstempels voor aanmaak en laatste update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_module');
    }
};
