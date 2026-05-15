<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team; // <-- ¡ESTA LÍNEA ES VITAL! Si falta, sale error 500.

class TeamController extends Controller
{
    public function pruebas()
    {
        // Buscamos el equipo con ID 1
        $team = Team::find(1);

        if (! $team) {
            return response()->json(['message' => 'Team not found'], 404);
        }

        return [
            'team' => $team,
            'players' => $team->players,
            'president' => $team->president,
            'games' => $team->gamesAsLocal,
        ];
    }
}
