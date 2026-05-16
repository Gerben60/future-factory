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
        Schema::table('vehicle_module', function (Blueprint $table) {
            // Voeg de 'status' kolom toe. Standaardwaarde 'pending' (nog niet begonnen).
            // Je kunt hier ook 'in_progress', 'completed' of andere statussen gebruiken.
            $table->string('status')->default('pending')->after('order'); // Voeg toe na 'order' kolom
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_module', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
