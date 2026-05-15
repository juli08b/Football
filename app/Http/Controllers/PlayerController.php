<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;

class PlayerController extends Controller
{
    public function pruebas()
    {
        $player = Player::find(1);

        if (! $player) {
            return response()->json(['message' => 'Player not found'], 404);
        }

        return [
            'player' => $player,
            'team' => $player->team,
            'goals' => $player->goals,
        ];
    }
}
