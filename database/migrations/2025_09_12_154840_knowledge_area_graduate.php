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
        Schema::create('knowledge_area_graduate', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->foreignId('graduate_id')->constrained('graduates'); // FK hacia 'graduates'
            $table->foreignId('knowledge_area_id')->constrained('knowledge_areas'); // FK hacia 'knowledge_areas'
            $table->timestamps(); // Crea 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_area_graduate'); // Elimina la tabla si existe
    }
};
