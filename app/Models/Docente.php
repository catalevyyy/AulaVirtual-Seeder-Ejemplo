<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',        // DNI agregado
        'email',      // Opcional si lo manejas
        'telefono',   // Opcional si lo manejas
        'materia_id'  // Materia principal a cargo
    ];

    /**
     * Relación con la materia principal
     */
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
}
