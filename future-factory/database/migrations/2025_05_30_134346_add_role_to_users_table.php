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
        Schema::table('users', function (Blueprint $table) {
            // Voeg de 'role' kolom toe na de 'email' kolom
            // Standaardwaarde is 'klant', zoals in de user story gespecificeerd
            $table->string('role')->default('klant')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Verwijder de 'role' kolom als de migratie wordt teruggedraaid
            $table->dropColumn('role');
        });
    }
};
