<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = [
        'name',
        'description',
        'level',
        'goal',
        'duration',
    ];


  
    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_workouts');
    }
    public function favoritedBy()
    {
       return $this->belongsToMany(User::class, 'user_workout_favorites');
    }

    public function exercises()
    {
       return $this->belongsToMany(Exercise::class, 'workout_exercises')
        ->withPivot('reps', 'sets', 'duration_seconds');
    }
}
