<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cortina extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'aula_id',
        'numeroSerie',
        'modelo',
        'posicion' // 0 a 100
    ];
}