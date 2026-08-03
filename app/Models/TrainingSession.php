<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $fillable = [
        'coach_id',
        'title',
        'start_time',
        'end_time',
        'duration',
    ];


    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }


public function users()
{
    return $this->belongsToMany(User::class, 'user_sessions', 'session_id', 'user_id');
}
}
