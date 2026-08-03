<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use App\Http\Requests\TrainingSessionRequest;

class TrainingSessionController extends Controller
{

    public function index()
    {
        $sessions = TrainingSession::with('coach:id,first_name,last_name,photo_path')
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'   => true,
            'sessions' => $sessions
        ], 200);
    }


    public function show(TrainingSession $session)
    {
        $session->load('coach:id,first_name,last_name,photo_path');

        return response()->json([
            'status'  => true,
            'session' => $session
        ], 200);
    }


    public function store(TrainingSessionRequest $request)
    {
        $session = TrainingSession::create([
            'coach_id'   => auth::id(),
            'title'      => $request->title,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'duration'   => $request->duration,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الجلسة بنجاح!',
            'session' => $session
        ], 201);
    }


    public function update(TrainingSessionRequest $request, TrainingSession $session)
    {
        if ($session->coach_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاي الجلسة مش تبعتك!'
            ], 403);
        }

        $session->update([
            'title'      => $request->title,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'duration'   => $request->duration,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تعديل الجلسة بنجاح!',
            'session' => $session
        ], 200);
    }


    public function destroy(TrainingSession $session)
    {
        if ($session->coach_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاي الجلسة مش تبعتك!'
            ], 403);
        }

        $session->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الجلسة بنجاح!'
        ], 200);
    }


    public function join(TrainingSession $session)
    {
        $userId = auth::id();


        $exists = $session->users()->where('user_id', $userId)->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'أنت مسجل بهاي الجلسة مسبقاً!'
            ], 400);
        }

        $session->users()->attach($userId);

        return response()->json([
            'status'  => true,
            'message' => 'تم الانضمام للجلسة بنجاح!'
        ], 200);
    }


     public function myCoachSessions()
    {
        $sessions = TrainingSession::where('coach_id', auth::id())
        ->withCount('users')
        ->latest()
        ->get();

         return response()->json([
        'status'   => true,
        'sessions' => $sessions
        ], 200);
    }
}
