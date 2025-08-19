<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\ActaController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Rutas para Elecciones
Route::resource('elections', ElectionController::class);

// Rutas para Candidatos
Route::resource('candidates', CandidateController::class);

// Rutas para Mesas
Route::resource('mesas', MesaController::class);

// Rutas para Actas
Route::resource('actas', ActaController::class);
