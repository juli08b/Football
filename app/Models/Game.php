<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    public function gameTeams()
    {
        return $this->hasMany(GameTeam::class);
    }
}
