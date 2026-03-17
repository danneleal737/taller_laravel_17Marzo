<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_games');
    }

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }
}
