<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id(); // Crea columna 'id' como clave primaria autoincremental
            $table->string('name', 45); // Crea columna 'name' tipo string con máximo 45 caracteres
            $table->foreignId('country_id')->constrained('countries'); // Llave foránea que referencia 'id' de 'countries'
            $table->timestamps(); // Crea columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('states'); // Elimina la tabla 'states' si existe
    }
};
