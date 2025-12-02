<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    /**
     * Muestra la lista de todas las materias.
     */
    public function index()
    {
        $materias = Materia::all();
        return view('materias.index', compact('materias'));
    }

    /**
     * Muestra el formulario para crear una nueva materia.
     */
    public function create()
    {
        // NO se pasa la variable $materias aquí, resolviendo el error.
        return view('materias.create');
    }

    /**
     * Guarda una nueva materia en la base de datos.
     */
    public function store(Request $request)
    {
        // Validaciones asumidas para nombre, código y descripción
        $request->validate([
            'nombre' => 'required|string|max:255|unique:materias,nombre',
            'codigo' => 'required|string|max:10|unique:materias,codigo',
            'descripcion' => 'nullable|string|max:255',
        ]);

        try {
            Materia::create($request->all());
            return redirect()->route('materias.index')->with('success', 'Materia creada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('materias.index')->with('error', 'Error al crear la materia: ' . $e->getMessage());
        }
    }

    // ... (Métodos show, edit, update y destroy) ...
    public function show(Materia $materia)
    {
        return view('materias.show', compact('materia'));
    }

    public function edit(Materia $materia)
    {
        return view('materias.edit', compact('materia'));
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:materias,nombre,' . $materia->id,
            'codigo' => 'required|string|max:10|unique:materias,codigo,' . $materia->id,
            'descripcion' => 'nullable|string|max:255',
        ]);

        try {
            $materia->update($request->all());
            return redirect()->route('materias.index')->with('success', 'Materia actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('materias.index')->with('error', 'Error al actualizar la materia: ' . $e->getMessage());
        }
    }

    public function destroy(Materia $materia)
    {
        try {
            $materia->delete();
            return redirect()->route('materias.index')->with('success', 'Materia eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('materias.index')->with('error', 'Error al eliminar la materia. Asegúrese de que no esté asignada a ningún docente u horario.');
        }
    }
}