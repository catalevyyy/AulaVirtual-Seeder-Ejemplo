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
        // Nota: Laravel usa nombres de tabla pivote singulares ordenados alfabéticamente si no se especifica.
        // Pero aquí usamos el nombre explícito del archivo.
        Schema::create('aire_acondicionado_cortina', function (Blueprint $table) {
            
            // Columna para Aire Acondicionado (FK)
            $table->foreignId('aire_acondicionado_id')
                  ->constrained('aires_acondicionados') 
                  ->onDelete('cascade');
                  
            // Columna para Cortina (FK)
            $table->foreignId('cortina_id')
                  ->constrained('cortinas') // Asegura que la tabla de cortinas sea correcta
                  ->onDelete('cascade');
                  
            // Define ambas claves como la clave primaria compuesta
            $table->primary(['aire_acondicionado_id', 'cortina_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aire_acondicionado_cortina');
    }
};