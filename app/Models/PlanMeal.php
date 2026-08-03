<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanMeal extends Model
{
    protected $fillable = [
        'meal_id',
        'total_calons',
        'player_id',
        'plan_start_date',
        'required_water',
        'amount',
    ];

  
    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
