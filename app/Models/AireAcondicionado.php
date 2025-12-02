<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AireAcondicionado extends Model
{
    use HasFactory;
    
    protected $table = 'aires_acondicionados'; // Asegura el nombre plural
    
    protected $fillable = [
        'aula_id',
        'numeroSerie',
        'marca',
        'modelo',
        'estado' // encendido/apagado
    ];
}