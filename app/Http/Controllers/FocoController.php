<?php

namespace App\Http\Controllers;

use App\Models\Foco;
use App\Models\Aula;
use Illuminate\Http\Request;

class FocoController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Foco $foco)
    {
        $aulas = Aula::all();
        return view('focos.edit', compact('foco', 'aulas'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Foco $foco)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'numeroSerie' => 'required|string|max:255|unique:focos,numeroSerie,' . $foco->id,
            'marca' => 'required|string|max:255',
            'estado' => 'required|in:encendido,apagado,mantenimiento',
            'color' => 'nullable|string|max:50',
            'intensidad' => 'nullable|integer|min:0|max:100',
        ]);

        $foco->update($request->all());

        return redirect()->route('focos.index')->with('success', '¡Foco actualizado exitosamente!');
    }

    // ... destroy (ya implementado)
}