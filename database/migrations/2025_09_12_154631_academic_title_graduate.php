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
        Schema::create('academic_title_graduate', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->foreignId('graduate_id')->constrained('graduates'); // FK hacia 'graduates'
            $table->foreignId('academic_title_id')->constrained('academic_titles'); // FK hacia 'academic_titles'
            $table->timestamps(); // Crea 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_title_graduate'); // Elimina la tabla si existe
    }
};
