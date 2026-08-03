<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateCoach extends Model
{
    protected $fillable = [
        'coach_id',
        'player_id',
        'started_at',
    ];

  
    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }


    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }
}
