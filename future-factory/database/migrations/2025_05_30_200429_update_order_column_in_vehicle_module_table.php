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
            // Drop de bestaande 'order' kolom
            $table->dropColumn('order');
        });

        Schema::table('vehicle_module', function (Blueprint $table) {
            // Voeg de 'order' kolom opnieuw toe met een groter datatype
            // MEDIUMINT kan waarden tot 8.388.607 aan (signed) of 16.777.215 (unsigned)
            // SMALLINT kan waarden tot 32.767 aan (signed) of 65.535 (unsigned)
            // Laten we voor MediumInteger gaan voor de zekerheid.
            $table->mediumInteger('order')->unsigned()->default(0)->after('module_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_module', function (Blueprint $table) {
            // Draai de wijziging terug in de down() methode
            $table->dropColumn('order');
        });

        Schema::table('vehicle_module', function (Blueprint $table) {
            // Voeg de originele kolomdefinitie terug (als deze bijv. tinyInteger was)
            $table->tinyInteger('order')->default(0)->after('module_id'); // Pas aan naar je originele type
        });
    }
};
