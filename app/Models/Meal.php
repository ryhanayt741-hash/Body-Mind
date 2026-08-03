<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'title',
        'description',
        'photo_path',
        'categories',
        'total_calories',
    ];



    public function planMeals()
    {
        return $this->hasMany(PlanMeal::class);
    }


   public function ingredients()
   {

       return $this->belongsToMany(NutritionalIngredient::class, 'meal_ingredients', 'meal_id', 'ingredient_id')
                ->withPivot('amount');
   }
}
