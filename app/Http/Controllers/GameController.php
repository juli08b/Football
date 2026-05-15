<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    public function pruebas()
    {
        $game = Game::find(1);

        if (! $game) {
            return response()->json(['message' => 'Game not found'], 404);
        }

        return [
            'game' => $game,
            'local_team' => $game->localTeam,
            'visitor_team' => $game->visitorTeam,
            'goals_scored' => $game->goals
        ];
    }
}
