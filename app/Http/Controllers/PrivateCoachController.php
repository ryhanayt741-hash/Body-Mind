<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\PrivateCoach;
use App\Models\User;
use App\Http\Requests\PrivateCoachRequest;

class PrivateCoachController extends Controller
{

    public function store(PrivateCoachRequest $request)
    {

        $coach = User::find($request->coach_id);

        if ($coach->type !== 'coach') {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم مش مدرب!'
            ], 400);
        }

        $exists = PrivateCoach::where('coach_id', $request->coach_id)
            ->where('player_id', auth::id())
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'عندك مدرب خاص موجود مسبقاً!'
            ], 400);
        }

        $privateCoach = PrivateCoach::create([
            'coach_id'   => $request->coach_id,
            'player_id'  => auth::id(),
            'started_at' => now(),
        ]);

        return response()->json([
            'status'        => true,
            'message'       => 'تم تعيين المدرب الخاص بنجاح!',
            'private_coach' => $privateCoach
        ], 201);
    }


    public function myCoach()
    {
        $privateCoach = PrivateCoach::where('player_id', auth::id())
            ->with('coach:id,first_name,last_name,photo_path')
            ->latest()
            ->first();

        return response()->json([
            'status'        => true,
            'private_coach' => $privateCoach
        ], 200);
    }


  public function myPlayers()
   {
   
    $players = PrivateCoach::where('coach_id', Auth::id())
        ->with('player:id,first_name,last_name,photo_path')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'  => true,
        'players' => $players
    ], 200);
}


    public function destroy(PrivateCoach $privateCoach)
    {
        if ($privateCoach->player_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المدرب مش تبعك!'
            ], 403);
        }

        $privateCoach->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم إنهاء علاقة المدرب الخاص بنجاح!'
        ], 200);
    }
}
