<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'player_id',
        'coach_id',
        'rating',
        'comment',
        'type',
        'plan_id',
    ];
    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }
    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
}
