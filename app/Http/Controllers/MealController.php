<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;
use App\Http\Requests\MealRequest;
use Illuminate\Support\Facades\Storage;

class MealController extends Controller
{
    // ===== جلب كل الوجبات =====
    public function index(Request $request)
    {
        $meals = Meal::when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->categories, function ($query) use ($request) {
                $query->where('categories', $request->categories);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'meals'  => $meals
        ], 200);
    }


    public function show(Meal $meal)
    {
        $meal->load('ingredients');

        return response()->json([
            'status' => true,
            'meal'   => $meal
        ], 200);
    }


    public function store(MealRequest $request)
    {
        $photoPath = null;

        if ($request->hasFile('photo_path')) {
            $photoPath = $request->file('photo_path')->store('meals', 'public');
        }

        $meal = Meal::create([
            'title'          => $request->title,
            'description'    => $request->description,
            'photo_path'     => $photoPath,
            'categories'     => $request->categories,
            'total_calories' => $request->total_calories,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الوجبة بنجاح!',
            'meal'    => $meal
        ], 201);
    }

    public function update(MealRequest $request, Meal $meal)
    {
        if ($request->hasFile('photo_path')) {
            if ($meal->photo_path) {
                Storage::disk('public')->delete($meal->photo_path);
            }
            $meal->photo_path = $request->file('photo_path')->store('meals', 'public');
        }

        $meal->update([
            'title'          => $request->title,
            'description'    => $request->description,
            'photo_path'     => $meal->photo_path,
            'categories'     => $request->categories,
            'total_calories' => $request->total_calories,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تعديل الوجبة بنجاح!',
            'meal'    => $meal
        ], 200);
    }

    // ===== حذف وجبة =====
    public function destroy(Meal $meal)
    {
        if ($meal->photo_path) {
            Storage::disk('public')->delete($meal->photo_path);
        }

        $meal->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الوجبة بنجاح!'
        ], 200);
    }
}
