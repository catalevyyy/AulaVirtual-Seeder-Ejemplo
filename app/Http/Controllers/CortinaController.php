<?php

namespace App\Http\Controllers;

use App\Models\Cortina;
use App\Models\Aula;
use Illuminate\Http\Request;

class CortinaController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Cortina $cortina)
    {
        $aulas = Aula::all();
        return view('cortinas.edit', compact('cortina', 'aulas'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Cortina $cortina)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'numeroSerie' => 'required|string|max:255|unique:cortinas,numeroSerie,' . $cortina->id,
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'posicion' => 'required|integer|min:0|max:100', // 0 es cerrado, 100 es abierto
        ]);

        $cortina->update($request->all());

        return redirect()->route('cortinas.index')->with('success', '¡Cortina actualizada exitosamente!');
    }

    // ... destroy (ya implementado)
}