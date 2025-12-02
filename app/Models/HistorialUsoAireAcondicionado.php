<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialUsoAireAcondicionado extends Model
{
    use HasFactory;
    
    protected $table = 'historial_uso_aires_acondicionados'; // Asegura el nombre plural
    
    protected $fillable = [
        'aire_acondicionado_id',
        'fecha',
        'horaInicio',
        'horaFin',
        'temperatura'
    ];
}