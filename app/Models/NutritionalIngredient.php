<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NutritionalIngredient extends Model
{
    protected $fillable = [
        'name',
        'unit_of_measurement',
        'health_benefits',
        'calories',
        'protein_content',
        'fat_content',
        'carbohydrates',
        'fiber_content',
    ];

    // المكون موجود بكثير وجبات
    public function meals()
    {
        return $this->belongsToMany(Meal::class, 'meal_ingredients')
            ->withPivot('amount');
    }
}
