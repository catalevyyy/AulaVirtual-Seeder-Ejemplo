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
        // Nota: Las tablas pivote de Laravel no usan auto-incrementing ID por defecto.
        Schema::create('aire_acondicionado_foco', function (Blueprint $table) {
            
            // Columna para Aire Acondicionado (FK)
            $table->foreignId('aire_acondicionado_id')
                  ->constrained('aires_acondicionados') // Asegura que la tabla de referencia sea correcta
                  ->onDelete('cascade');
                  
            // Columna para Foco (FK)
            $table->foreignId('foco_id')
                  ->constrained('focos') // Asegura que la tabla de referencia sea correcta
                  ->onDelete('cascade');
                  
            // Define ambas claves como la clave primaria compuesta (para asegurar unicidad)
            $table->primary(['aire_acondicionado_id', 'foco_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aire_acondicionado_foco');
    }
};