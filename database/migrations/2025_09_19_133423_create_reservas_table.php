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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id(); 
            // Añade aquí otros campos de la reserva (ej: fecha, docente_id, aula_id)
            
            // CORRECCIÓN CLAVE: Usamos foreignId() para asegurar el tipo de dato BIGINT UNSIGNED
            $table->foreignId('horario_id')
                  ->constrained('horarios') // Debe apuntar al nombre de la tabla de horarios
                  ->onDelete('cascade');
                  
            // Si la reserva depende de un usuario o docente, incluye esas claves:
            // $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            // $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};