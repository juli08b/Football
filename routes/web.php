<?php

use Illuminate\Support\Facades\Route;

// Importamos todos tus controladores de Football
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PresidentController;

Route::get('/', function () {
    return view('welcome');
});

// --- RUTAS DE PRUEBA (ESTILO MASTER) ---

// Ruta para ver Equipos y sus relaciones
Route::get('/prueba-teams', [TeamController::class, 'pruebas']);

// Ruta para ver Jugadores, su equipo y sus goles
Route::get('/prueba-players', [PlayerController::class, 'pruebas']);

// Ruta para ver Goles, quién lo hizo y en qué partido
Route::get('/prueba-goals', [GoalController::class, 'pruebas']);

// Ruta para ver Partidos y los equipos que juegan (Relación GameTeam)
Route::get('/prueba-games', [GameController::class, 'pruebas']);

// Ruta para ver Presidentes y su equipo asignado
Route::get('/prueba-presidents', [PresidentController::class, 'pruebas']);
