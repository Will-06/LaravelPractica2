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
        Schema::create('company_graduate', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->foreignId('graduate_id')->constrained('graduates'); // FK hacia 'graduates'
            $table->foreignId('company_id')->constrained('companies'); // FK hacia 'companies'
            $table->boolean('is_current')->nullable(); // Indica si el trabajo es actual (opcional)
            $table->string('company_area', 50)->nullable(); // Área en la que trabajó (opcional)
            $table->timestamps(); // Crea 'created_at' y 'updated_at' (opcional)
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_graduate'); // Elimina la tabla si existe
    }
};
