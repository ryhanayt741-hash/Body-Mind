<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\TrainingSession;
use App\Http\Requests\AttendanceRequest;

class AttendanceController extends Controller
{

    public function store(AttendanceRequest $request)
    {

        $session = TrainingSession::find($request->session_id);

        if ($session->coach_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاي الجلسة مش تبعتك!'
            ], 403);
        }

        $exists = Attendance::where('session_id', $request->session_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'تم تسجيل الحضور مسبقاً!'
            ], 400);
        }

        $attendance = Attendance::create([
            'session_id'      => $request->session_id,
            'user_id'         => $request->user_id,
            'attendance_date' => now(),
            'status'          => $request->status,
        ]);

        return response()->json([
            'status'     => true,
            'message'    => 'تم تسجيل الحضور بنجاح!',
            'attendance' => $attendance
        ], 201);
    }

    public function sessionAttendance(TrainingSession $session)
    {
        if ($session->coach_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاي الجلسة مش تبعتك!'
            ], 403);
        }

        $attendance = Attendance::where('session_id', $session->id)
            ->with('user:id,first_name,last_name,photo_path')
            ->get();

        return response()->json([
            'status'     => true,
            'attendance' => $attendance
        ], 200);
    }


   public function myAttendance()
   {

    $attendance = Attendance::where('user_id', Auth::id())
        ->with('session:id,title,start_time')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'     => true,
        'attendance' => $attendance
    ], 200);
    }
}
