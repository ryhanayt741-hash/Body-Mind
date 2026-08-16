<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutExercise extends Model
{
    
    protected $table = 'workout_exercises';
    protected $fillable = [
        'workout_id',
        'exercise_id',
        'reps',
        'sets',
        'duration_seconds',
    ];
}
