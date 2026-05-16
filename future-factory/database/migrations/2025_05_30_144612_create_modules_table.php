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
        Schema::create('modules', function (Blueprint $table) {
            $table->id(); // Unieke ID voor elke module

            // Unieke naam, bijv. "Chassis nikinella", "Aandrijving waterstof138"
            $table->string('name')->unique();

            // Type module (enum om te valideren tegen specifieke types)
            $table->enum('type', ['chassis', 'aandrijving', 'wielen', 'stuur', 'stoelen_zadel']);

            // JSONB kolom voor variabele eigenschappen per moduletype
            // Dit is handig omdat de eigenschappen per type verschillen
            $table->json('description')->nullable();

            // Benodigde tijd voor montage in blokken van 2 uur
            $table->unsignedTinyInteger('assembly_time_blocks');

            // Kosten per module
            $table->decimal('cost', 10, 2); // 10 cijfers totaal, 2 na de komma

            // Pad naar de afbeelding van de module
            $table->string('image_path')->nullable();

            // Tijdstempels voor aanmaak en laatste update
            $table->timestamps();

            // Voor soft-deleting, zoals in User Story 9 gevraagd
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
