<?php

namespace App\Http\Controllers;

use App\Models\AireAcondicionado;
use App\Models\Aula;
use Illuminate\Http\Request;

class AireAcondicionadoController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(AireAcondicionado $aireAcondicionado)
    {
        $aulas = Aula::all();
        return view('aires_acondicionados.edit', compact('aireAcondicionado', 'aulas'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, AireAcondicionado $aireAcondicionado)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'numeroSerie' => 'required|string|max:255|unique:aires_acondicionados,numeroSerie,' . $aireAcondicionado->id,
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'estado' => 'required|in:encendido,apagado,mantenimiento',
            'temperaturaActual' => 'nullable|integer|min:16|max:30',
        ]);

        $aireAcondicionado->update($request->all());

        return redirect()->route('aires_acondicionados.index')->with('success', '¡Aire Acondicionado actualizado exitosamente!');
    }

    // ... destroy (ya implementado)
}