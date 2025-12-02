<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Docente;

class ProfesorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'nombre' => 'Pablo',
            'apellido' => 'Espinola',
            'dni' => '75657483',      
            'email' => 'pablite@esim.edu.ar',  
            'telefono' => '376458921', 
            'materia_id' => 'robotica',
        ]);
    }
}
