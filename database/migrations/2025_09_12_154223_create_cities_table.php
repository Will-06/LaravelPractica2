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
        Schema::create('cities', function (Blueprint $table) {
            $table->id(); // Crea columna 'id' como clave primaria autoincremental
            $table->string('name', 45); // Crea columna 'name' tipo string con máximo 45 caracteres
            $table->foreignId('state_id')->constrained('states'); // Llave foránea que referencia 'id' de 'states'
            $table->timestamps(); // Crea columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities'); // Elimina la tabla 'cities' si existe
    }
};
