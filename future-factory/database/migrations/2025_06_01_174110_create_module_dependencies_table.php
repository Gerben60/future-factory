<?php

// database/migrations/YYYY_MM_DD_create_module_dependencies_table.php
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
        Schema::create('module_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->foreignId('depends_on_module_id')->constrained('modules')->onDelete('cascade');
            $table->timestamps();

            // Voeg een unieke constraint toe om dubbele afhankelijkheden te voorkomen
            $table->unique(['module_id', 'depends_on_module_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_dependencies');
    }
};