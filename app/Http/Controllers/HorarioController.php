<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Horario $horario)
    {
        return view('horarios.edit', compact('horario'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Horario $horario)
    {
        $request->validate([
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'turno' => 'required|in:Mañana,Tarde,Noche',
            'periodo' => 'required|in:1,2,3,4,5,6,7,8',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
        ]);

        $horario->update($request->all());

        return redirect()->route('horarios.index')->with('success', '¡Horario actualizado exitosamente!');
    }

    // ... destroy (ya implementado)
}