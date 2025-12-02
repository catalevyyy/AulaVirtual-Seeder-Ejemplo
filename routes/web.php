<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\MuebleController;
use App\Http\Controllers\FocoController;
use App\Http\Controllers\AireAcondicionadoController;
use App\Http\Controllers\CortinaController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\HistorialFocoController;
use App\Http\Controllers\HistorialUsoAireAcondicionadoController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ======================================================================
// RUTA DE INICIO (DASHBOARD O PÁGINA PRINCIPAL)
// Puedes cambiar 'welcome' por 'home' o la vista que uses como principal.
// ======================================================================
Route::get('/', function () {
    // Si tienes un Dashboard, usa: return view('dashboard');
    return view('welcome'); 
});


// ======================================================================
// RUTAS DE RECURSOS (CRUD)
// Define las 7 acciones (index, create, store, show, edit, update, destroy)
// para cada uno de tus 12 modelos.
// ======================================================================


// ------------------------------------
// 1. GESTIÓN ACADÉMICA Y DE ESPACIOS
// ------------------------------------
Route::resource('aulas', AulaController::class);
Route::resource('materias', MateriaController::class);
Route::resource('docentes', DocenteController::class);
Route::resource('horarios', HorarioController::class);
Route::resource('reservas', ReservaController::class);


// ------------------------------------
// 2. INVENTARIO Y DISPOSITIVOS (MUEBLES E INTELIGENTES)
// ------------------------------------
Route::resource('muebles', MuebleController::class);
Route::resource('focos', FocoController::class);
Route::resource('aires_acondicionados', AireAcondicionadoController::class);
Route::resource('cortinas', CortinaController::class);


// ------------------------------------
// 3. LOGS E INFORMES
// ------------------------------------
Route::resource('disponibilidades', DisponibilidadController::class);

// El nombre de esta ruta es largo, pero necesario para evitar colisiones
Route::resource('historial_focos', HistorialFocoController::class);

// El nombre de esta ruta es largo, pero necesario para evitar colisiones
Route::resource('historial_uso_aires_acondicionados', HistorialUsoAireAcondicionadoController::class);


// ======================================================================
// RUTAS DE AUTENTICACIÓN (Descomentar si usas Breeze/Jetstream/UI)
// ======================================================================
// Auth::routes();
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');