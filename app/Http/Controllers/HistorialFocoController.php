<?php

namespace App\Http\Controllers;

use App\Models\HistorialFoco;
use App\Models\Foco;
use Illuminate\Http\Request;

class HistorialFocoController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(HistorialFoco $historialFoco)
    {
        $focos = Foco::all();
        return view('historial_focos.edit', compact('historialFoco', 'focos'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, HistorialFoco $historialFoco)
    {
        $request->validate([
            'foco_id' => 'required|exists:focos,id',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => 'required|in:encendido,apagado',
            'duracionMinutos' => 'nullable|integer|min:1',
        ]);

        $historialFoco->update($request->all());

        return redirect()->route('historial_focos.index')->with('success', '¡Registro de historial de foco actualizado exitosamente!');
    }

    // ... destroy (ya implementado)
}