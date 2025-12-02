<?php

namespace App\Http\Controllers;

use App\Models\HistorialUsoAireAcondicionado;
use App\Models\AireAcondicionado;
use Illuminate\Http\Request;

class HistorialUsoAireAcondicionadoController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(HistorialUsoAireAcondicionado $historialUsoAireAcondicionado)
    {
        $aires = AireAcondicionado::all();
        return view('historial_uso_aires_acondicionados.edit', compact('historialUsoAireAcondicionado', 'aires'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, HistorialUsoAireAcondicionado $historialUsoAireAcondicionado)
    {
        $request->validate([
            'aire_acondicionado_id' => 'required|exists:aires_acondicionados,id',
            'fecha' => 'required|date',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
            'temperatura' => 'required|numeric|min:16|max:30',
        ]);

        $historialUsoAireAcondicionado->update($request->all());

        return redirect()->route('historial_uso_aires_acondicionados.index')->with('success', '¡Registro de uso de Aire Acondicionado actualizado!');
    }

    // ... destroy (ya implementado)
}