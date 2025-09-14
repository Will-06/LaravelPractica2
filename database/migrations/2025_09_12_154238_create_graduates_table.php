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
        Schema::create('graduates', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('name', 55); // Nombre del egresado
            $table->date('birth_date'); // Fecha de nacimiento
            $table->string('phone', 50)->nullable(); // Teléfono (opcional)
            $table->string('address', 150)->nullable(); // Dirección (opcional)
            $table->string('email', 60)->nullable(); // Correo electrónico (opcional)
            $table->string('linkedin_name', 50)->nullable(); // Nombre en LinkedIn (opcional)
            $table->string('facebook_name', 50)->nullable(); // Nombre en Facebook (opcional)
            $table->string('facebook_link', 255)->nullable(); // Enlace a perfil de Facebook (opcional)
            $table->string('twitter', 50)->nullable(); // Usuario de Twitter (opcional)
            $table->year('undergraduate_graduation_year')->nullable(); // Año de graduación (opcional)
            $table->longText('graduation_modality')->nullable(); // Modalidad de graduación (opcional)
            $table->foreignId('city_id')->constrained('cities'); // Llave foránea a la tabla 'cities'
            $table->timestamps(); // Crea 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduates'); // Elimina la tabla 'graduates' si existe
    }
};
