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
        Schema::create('entidades', function (Blueprint $table) {
            $table->id();                              // ID autoincremental
            $table->string('nit', 10)->unique();       // Identificador único de la entidad
            $table->string('nombre');                  // Nombre de la entidad
            $table->string('direccion');               // Dirección
            $table->string('telefono');                // Teléfono
            $table->timestamps();                      // created_at y updated_at
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entidades');
    }
};




