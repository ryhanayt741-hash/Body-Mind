<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use App\Http\Requests\WorkoutRequest;

class WorkoutController extends Controller
{

    public function index(Request $request)
    {
        $workouts = Workout::when($request->level, function ($query) use ($request) {
                $query->where('level', $request->level);
            })
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'   => true,
            'workouts' => $workouts
        ], 200);
    }


    public function show(Workout $workout)
    {

        $workout->load(['exercises' => function ($query) {
            $query->withPivot('id', 'reps', 'sets', 'duration_seconds');
        }]);

        return response()->json([
            'status'  => true,
            'workout' => $workout
        ], 200);
    }


    public function store(WorkoutRequest $request)
    {
        $workout = Workout::create([
            'name'        => $request->name,
            'description' => $request->description,
            'level'       => $request->level,
            'goal'        => $request->goal,
            'duration'    => $request->duration,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الخطة التدريبية بنجاح!',
            'workout' => $workout
        ], 201);
    }


    public function update(WorkoutRequest $request, Workout $workout)
    {
        $workout->update([
            'name'        => $request->name,
            'description' => $request->description,
            'level'       => $request->level,
            'goal'        => $request->goal,
            'duration'    => $request->duration,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تعديل الخطة التدريبية بنجاح!',
            'workout' => $workout
        ], 200);
    }


    public function destroy(Workout $workout)
    {
        $workout->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الخطة التدريبية بنجاح!'
        ], 200);
    }


    public function addExercise(Workout $workout, Request $request)
    {

        $request->validate([
            'exercise_id'      => 'required|exists:exercises,id',
            'reps'             => 'nullable|integer',
            'sets'             => 'nullable|integer',
            'duration_seconds' => 'nullable|integer',
        ]);


        $workout->exercises()->syncWithoutDetaching([
            $request->exercise_id => [
                'reps'             => $request->reps,
                'sets'             => $request->sets,
                'duration_seconds' => $request->duration_seconds,
            ]
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة التمرين وتفاصيله للخطة بنجاح!'
        ], 200);
    }


    public function removeExercise(Workout $workout, Request $request)
    {
        $request->validate([
            'exercise_id' => 'required|exists:exercises,id'
        ]);

        $workout->exercises()->detach($request->exercise_id);

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف التمرين من الخطة بنجاح!'
        ], 200);
    }
}
