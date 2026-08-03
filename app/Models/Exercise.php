<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'video_url',
        'is_general',
    ];



    public function workout()
    {
       return $this->belongsToMany(Workout::class, 'workout_exercises')
        ->withPivot('reps', 'sets', 'duration_seconds');
    }
 public function workouts()
{
    return $this->belongsToMany(Workout::class, 'workout_exercises');
   
}
}
