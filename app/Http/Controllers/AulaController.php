<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    public function index()
    {
        $aulas = Aula::all();
        return view('aulas.index', compact('aulas'));
    }

    public function create()
    {
        return view('aulas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDACIÓN SIMPLIFICADA
        $request->validate([
            'nombre' => 'required|string|max:255|unique:aulas,nombre',
            'ubicacion' => 'nullable|string|max:255',
            'estado' => 'required|in:Disponible,Ocupada,Mantenimiento',
        ]);

        try {
            Aula::create($request->all());
            return redirect()->route('aulas.index')->with('success', 'Aula creada exitosamente.');
        } catch (\Exception $e) {
            // Este catch debería capturar errores de base de datos, incluyendo 'Column not found'
            return redirect()->route('aulas.index')->with('error', 'Error al crear el aula: ' . $e->getMessage());
        }
    }

    public function show(Aula $aula)
    {
        return view('aulas.show', compact('aula'));
    }

    public function edit(Aula $aula)
    {
        return view('aulas.edit', compact('aula'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aula $aula)
    {
        // VALIDACIÓN SIMPLIFICADA
        $request->validate([
            'nombre' => 'required|string|max:255|unique:aulas,nombre,' . $aula->id,
            'ubicacion' => 'nullable|string|max:255',
            'estado' => 'required|in:Disponible,Ocupada,Mantenimiento',
        ]);

        try {
            $aula->update($request->all());
            return redirect()->route('aulas.index')->with('success', 'Aula actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('aulas.index')->with('error', 'Error al actualizar el aula: ' . $e->getMessage());
        }
    }

    public function destroy(Aula $aula)
    {
        try {
            $aula->delete();
            return redirect()->route('aulas.index')->with('success', 'Aula eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('aulas.index')->with('error', 'Error al eliminar el aula. Asegúrese de que no tenga reservas, dispositivos o muebles asociados.');
        }
    }
}