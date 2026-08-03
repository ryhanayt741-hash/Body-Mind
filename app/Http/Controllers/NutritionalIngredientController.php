<?php

namespace App\Http\Controllers;

use App\Models\NutritionalIngredient;
use Illuminate\Http\Request;
use App\Http\Requests\NutritionalIngredientRequest;

class NutritionalIngredientController extends Controller
{

    public function index(Request $request)
    {
        $ingredients = NutritionalIngredient::when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'      => true,
            'ingredients' => $ingredients
        ], 200);
    }


    public function show(NutritionalIngredient $ingredient)
    {
        return response()->json([
            'status'     => true,
            'ingredient' => $ingredient
        ], 200);
    }


    public function store(NutritionalIngredientRequest $request)
    {
        $ingredient = NutritionalIngredient::create([
            'name'                => $request->name,
            'unit_of_measurement' => $request->unit_of_measurement,
            'health_benefits'     => $request->health_benefits,
            'calories'            => $request->calories,
            'protein_content'     => $request->protein_content,
            'fat_content'         => $request->fat_content,
            'carbohydrates'       => $request->carbohydrates,
            'fiber_content'       => $request->fiber_content,
        ]);

        return response()->json([
            'status'     => true,
            'message'    => 'تم إضافة المكون الغذائي بنجاح!',
            'ingredient' => $ingredient
        ], 201);
    }


    public function update(NutritionalIngredientRequest $request, NutritionalIngredient $ingredient)
    {
        $ingredient->update([
            'name'                => $request->name,
            'unit_of_measurement' => $request->unit_of_measurement,
            'health_benefits'     => $request->health_benefits,
            'calories'            => $request->calories,
            'protein_content'     => $request->protein_content,
            'fat_content'         => $request->fat_content,
            'carbohydrates'       => $request->carbohydrates,
            'fiber_content'       => $request->fiber_content,
        ]);

        return response()->json([
            'status'     => true,
            'message'    => 'تم تعديل المكون الغذائي بنجاح!',
            'ingredient' => $ingredient
        ], 200);
    }

    public function destroy(NutritionalIngredient $ingredient)
    {
        $ingredient->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف المكون الغذائي بنجاح!'
        ], 200);
    }
}
