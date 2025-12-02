<?php

namespace App\Http\Controllers;

use App\Models\Disponibilidad;
use App\Models\Docente;
use Illuminate\Http\Request;

class DisponibilidadController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Disponibilidad $disponibilidad)
    {
        $docentes = Docente::all();
        return view('disponibilidades.edit', compact('disponibilidad', 'docentes'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Disponibilidad $disponibilidad)
    {
        $request->validate([
            'docente_id' => 'required|exists:docentes,id',
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
        ]);

        $disponibilidad->update($request->all());

        return redirect()->route('disponibilidades.index')->with('success', '¡Disponibilidad actualizada exitosamente!');
    }

    // ... destroy (ya implementado)
}