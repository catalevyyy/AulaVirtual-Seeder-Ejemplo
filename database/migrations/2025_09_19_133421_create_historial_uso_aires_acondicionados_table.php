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
        Schema::create('historial_uso_aires_acondicionados', function (Blueprint $table) {
            $table->id(); 
            $table->date('fecha');
            $table->time('horaFin');
            $table->integer('temperatura');
            
            // Definición de la clave foránea
            // Asumo que tu tabla se llama 'aires_acondicionados'
            $table->foreignId('aire_acondicionado_id')
                  ->constrained('aires_acondicionados')
                  ->onDelete('cascade');
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * ESTA ES LA PARTE CLAVE: Se asegura de que la tabla se borre.
     */
    public function down(): void
    {
        // 1. Borrar la clave foránea primero (opcional, pero buena práctica)
        Schema::table('historial_uso_aires_acondicionados', function (Blueprint $table) {
            $table->dropForeign(['aire_acondicionado_id']);
        });
        
        // 2. Borrar la tabla principal.
        Schema::dropIfExists('historial_uso_aires_acondicionados');
    }
};