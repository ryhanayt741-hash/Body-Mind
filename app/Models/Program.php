<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'title',
        'level',
    ];
    public function workouts()
    {
       return $this->belongsToMany(Workout::class, 'program_workouts')
        ->withPivot('day_number');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_programs')
            ->withPivot('expiry_date');
    }
}
