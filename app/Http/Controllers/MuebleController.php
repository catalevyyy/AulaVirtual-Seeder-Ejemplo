<?php

namespace App\Http\Controllers;

use App\Models\Mueble;
use App\Models\Aula;
use Illuminate\Http\Request;

class MuebleController extends Controller
{
    // ... index, create, store (ya implementados)

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Mueble $mueble)
    {
        $aulas = Aula::all();
        return view('muebles.edit', compact('mueble', 'aulas'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Mueble $mueble)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'tipo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer|min:1',
            'estadoConservacion' => 'required|in:bueno,regular,malo',
        ]);

        $mueble->update($request->all());

        return redirect()->route('muebles.index')->with('success', '¡Mueble/Equipo actualizado exitosamente!');
    }

    // ... destroy (ya implementado)
}