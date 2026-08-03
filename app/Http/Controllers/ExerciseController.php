<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use App\Http\Requests\ExerciseRequest;
use Illuminate\Support\Facades\Storage;

class ExerciseController extends Controller
{

    public function index(Request $request)
    {
        $exercises = Exercise::when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
           ->when($request->has('is_general'), function ($query) use ($request) {
    $query->where('is_general', filter_var(
        $request->is_general, FILTER_VALIDATE_BOOLEAN
    ));
})

            ->when($request->level, function ($query) use ($request) {
                $query->whereHas('workouts', function ($q) use ($request) {
                    $q->where('level', $request->level);
                });
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'    => true,
            'exercises' => $exercises
        ], 200);
    }


    public function show(Exercise $exercise)
    {

        $exercise->load('workouts');

        return response()->json([
            'status'   => true,
            'exercise' => $exercise
        ], 200);
    }


    public function store(ExerciseRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('exercises', 'public');
        }

        $exercise = Exercise::create([
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'image_path'  => $imagePath,
            'video_url'   => $request->input('video_url'),
            'is_general'  => $request->input('is_general') ?? true,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'تم إضافة التمرين بنجاح!',
            'exercise' => $exercise
        ], 201);
    }


    public function update(ExerciseRequest $request, Exercise $exercise)
    {
        if ($request->hasFile('image_path')) {
            if ($exercise->image_path) {
                Storage::disk('public')->delete($exercise->image_path);
            }
            $exercise->image_path = $request->file('image_path')->store('exercises', 'public');
        }

        $exercise->update([
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'video_url'   => $request->input('video_url'),
            'is_general'  => $request->input('is_general') ?? $exercise->is_general,
            'image_path'  => $exercise->image_path,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'تم تعديل التمرين بنجاح!',
            'exercise' => $exercise
        ], 200);
    }

    public function destroy(Exercise $exercise)
    {
        if ($exercise->image_path) {
            Storage::disk('public')->delete($exercise->image_path);
        }

        $exercise->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف التمرين بنجاح!'
        ], 200);
    }
}
