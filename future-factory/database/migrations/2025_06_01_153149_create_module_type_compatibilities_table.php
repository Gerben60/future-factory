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
        Schema::create('module_type_compatibilities', function (Blueprint $table) {
            $table->id();
            $table->string('type_a'); // Bijv. 'chassis'
            $table->string('type_b'); // Bijv. 'wielen'
            $table->timestamps();

            // Voorkom dubbele vermeldingen (bijv. chassis-wielen en wielen-chassis zijn hetzelfde)
            // En voorkom dat een type compatibel is met zichzelf tenzij expliciet nodig (wat hier niet logisch is).
            // Unieke constraint voor geordende paren om duplicaten te voorkomen.
            $table->unique(['type_a', 'type_b']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_type_compatibilities');
    }
};