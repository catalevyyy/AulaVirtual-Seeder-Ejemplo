<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Docente;
use App\Models\Aula;
use App\Models\Materia;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Reserva $reserva)
    {
        $docentes = Docente::all();
        $aulas = Aula::all();
        $materias = Materia::all();
        return view('reservas.edit', compact('reserva', 'docentes', 'aulas', 'materias'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $request->validate([
            'docente_id' => 'required|exists:docentes,id',
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'fecha' => 'required|date',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
            'estado' => 'required|in:pendiente,confirmada,cancelada,finalizada',
        ]);

        // Lógica de validación de conflictos (Omisión por brevedad, asumo que se valida en el formulario)

        $reserva->update($request->all());

        return redirect()->route('reservas.index')->with('success', '¡Reserva actualizada exitosamente!');
    }

    // ... destroy (ya implementado)
}