<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\Materia; // Importamos el modelo Materia
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::with('materia')->get(); // Traemos la relación para mostrarla
        return view('docentes.index', compact('docentes'));
    }

    public function create()
    {
        $materias = Materia::all(); // Pasamos todas las materias a la vista
        return view('docentes.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'legajo' => 'required|string|max:20|unique:docentes,legajo',
            'materia_id' => 'required|exists:materias,id' // Validación de la relación
        ]);

        Docente::create($request->all());

        return redirect()->route('docentes.index')->with('success', 'Docente creado exitosamente.');
    }

    public function edit(Docente $docente)
    {
        $materias = Materia::all(); // Para que el select tenga opciones
        return view('docentes.edit', compact('docente','materias'));
    }

    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'legajo' => 'required|string|max:20|unique:docentes,legajo,' . $docente->id,
            'materia_id' => 'required|exists:materias,id'
        ]);

        $docente->update($request->all());

        return redirect()->route('docentes.index')->with('success', 'Docente actualizado exitosamente.');
    }

    public function destroy(Docente $docente)
    {
        $docente->delete();
        return redirect()->route('docentes.index')->with('success', 'Docente eliminado exitosamente.');
    }
}
