<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
class PlayerController extends Controller
{

    public function index()
    {
        $players = User::where('type', 'player')
            ->where('is_banned', false)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'players' => $players
        ], 200);
    }


    public function show(User $user)
    {
        if ($user->type !== 'player') {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم مش لاعب!'
            ], 400);
        }

        return response()->json([
            'status' => true,
            'player' => $user
        ], 200);
    }

    public function myPlayers()
    {

         $players = Subscription::where('coach_id', Auth::id())
        ->where('state', 'approved')
        ->with('player:id,first_name,last_name,photo_path,email,phone')
        ->latest()
        ->paginate(10);

        return response()->json([
        'status'  => true,

        'players' => $players->items(),

        'pagination' => [
            'current_page' => $players->currentPage(),
            'last_page'    => $players->lastPage(),
            'per_page'     => $players->perPage(),
            'total'        => $players->total(),
        ]
        ], 200);
    }

    public function progress(User $user)
    {
    $progress = $user->progress()
        ->orderBy('record_date')
        ->paginate(15);

    return response()->json([
        'status'   => true,
        'progress' => $progress->items(),
        'pagination' => [
            'current_page' => $progress->currentPage(),
            'last_page'    => $progress->lastPage(),
            'total'        => $progress->total(),
        ]
        ], 200);
   }
}
