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
        Schema::create('academic_titles', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->longText('title_name'); // Nombre del título académico (permite texto largo)
            $table->timestamps(); // Crea 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_titles'); // Elimina la tabla si existe
    }
};
