<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foco extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'aula_id',
        'numeroSerie',
        'marca',
        'estado' // encendido/apagado
    ];
}