<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\RecetaController;

// Dashboard
Route::get('/', function () {
    return view('dashboard');
});

//Reporte
Route::get('/reportes/recetas', [App\Http\Controllers\ReporteController::class, 'index'])->name('reportes.recetas');

// CRUDS
Route::resource('establecimientos', EstablecimientoController::class);
Route::resource('medicos', MedicoController::class);
Route::resource('pacientes', PacienteController::class);
Route::resource('medicamentos', MedicamentoController::class);
Route::resource('recetas', RecetaController::class);

