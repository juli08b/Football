<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{

    public function president()
    {
        return $this->belongsTo(President::class);
    }

 
}
