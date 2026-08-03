<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use App\Http\Requests\ProgramRequest;

class ProgramController extends Controller
{

    public function index(Request $request)
    {
        $programs = Program::when($request->level, function ($query) use ($request) {
                $query->where('level', $request->level);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'   => true,
            'programs' => $programs
        ], 200);
    }

    public function show(Program $program)
    {
        $program->load('workouts');

        return response()->json([
            'status'  => true,
            'program' => $program
        ], 200);
    }


    public function store(ProgramRequest $request)
    {
        $program = Program::create([
            'title' => $request->title,
            'level' => $request->level,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة البرنامج بنجاح!',
            'program' => $program
        ], 201);
    }


    public function update(ProgramRequest $request, Program $program)
    {
        $program->update([
            'title' => $request->title,
            'level' => $request->level,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تعديل البرنامج بنجاح!',
            'program' => $program
        ], 200);
    }

    public function destroy(Program $program)
    {
        $program->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف البرنامج بنجاح!'
        ], 200);
    }

  
    public function addWorkout(Program $program, Request $request)
    {
        $request->validate([
            'workout_id' => 'required|exists:workouts,id',
            'day_number' => 'nullable|integer',
        ]);

        $program->workouts()->syncWithoutDetaching([
            $request->workout_id => ['day_number' => $request->day_number]
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الخطة للبرنامج بنجاح!'
        ], 200);
    }
}
