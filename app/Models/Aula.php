<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $table = 'aulas';

    // SOLO CAMPOS SIMPLIFICADOS
    protected $fillable = [
        'nombre',
        'ubicacion',
        'estado',
    ];

    // Puedes mantener o añadir tus relaciones aquí
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'aula_id');
    }

    public function focos()
    {
        return $this->hasMany(Foco::class, 'aula_id');
    }

    public function airesAcondicionados()
    {
        return $this->hasMany(AireAcondicionado::class, 'aula_id');
    }
    
    public function cortinas()
    {
        return $this->hasMany(Cortina::class, 'aula_id');
    }

    public function muebles()
    {
        return $this->hasMany(Mueble::class, 'aula_id');
    }
}