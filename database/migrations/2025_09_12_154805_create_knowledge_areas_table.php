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
        Schema::create('knowledge_areas', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->longText('area_name'); // Nombre del área de conocimiento (texto largo)
            $table->timestamps(); // Crea 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_areas'); // Elimina la tabla si existe
    }
};
