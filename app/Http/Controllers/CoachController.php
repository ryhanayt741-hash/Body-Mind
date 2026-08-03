<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rating;

class CoachController extends Controller
{

    public function index()
    {
        $coaches = User::where('type', 'coach')
            ->where('is_banned', false)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'coaches' => $coaches
        ], 200);
    }

    public function show(User $user)
    {
        if ($user->type !== 'coach') {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم مش مدرب!'
            ], 400);
        }

        $ratings = Rating::where('coach_id', $user->id)
            ->where('type', 'coach')
            ->with('player:id,first_name,last_name,photo_path')
            ->latest()
            ->get();

        $averageRating = $ratings->avg('rating');

        return response()->json([
            'status'         => true,
            'coach'          => $user,
            'average_rating' => round($averageRating, 1),
            'ratings'        => $ratings
        ], 200);
    }

     public function search()
    {
       $searchTerm = (string) request('search');

       $coaches = User::where('type', 'coach')
        ->where('is_banned', false)
        ->where(function ($query) use ($searchTerm) {
            $query->where('first_name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('last_name', 'like', '%' . $searchTerm . '%');
        })
        ->paginate(10);

        return response()->json([
        'status'  => true,
        'coaches' => $coaches
        ], 200);
    }
}
