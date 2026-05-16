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
        Schema::create('robots', function (Blueprint $table) {
            $table->id(); // Unieke ID voor elke robot

            // Naam van de robot, bijv. "Robot TwoWheels"
            $table->string('name')->unique();

            // Specialisatie van de robot, bijv. "tweewielers", "waterstofvoertuigen", "zware voertuigen"
            $table->string('specialization');

            // Tijdstempels voor aanmaak en laatste update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('robots');
    }
};
