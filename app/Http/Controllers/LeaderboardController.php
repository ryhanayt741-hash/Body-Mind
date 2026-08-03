<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;
class LeaderboardController extends Controller
{

    public function daily()
   {
        $players = User::where('type', 'player')
        ->withCount(['progress as daily_score' => function ($query) {
            $query->whereDate('record_date', today());
        }])
        ->orderByDesc('daily_score')
        ->take(10)
        ->get(['id', 'first_name', 'last_name', 'photo_path']);

         return response()->json([
        'status'  => true,
        'period'  => 'daily',
        'leaders' => $players
         ], 200);
   }

    public function weekly()
    {
        $players = User::where('type', 'player')
            ->withCount(['progress as weekly_score' => function ($query) {
                $query->where('record_date', '>=', now()->startOfWeek());
            }])
            ->orderByDesc('weekly_score')
            ->take(10)
            ->get(['id', 'first_name', 'last_name', 'photo_path']);

        return response()->json([
            'status'  => true,
            'period'  => 'weekly',
            'leaders' => $players
        ], 200);
    }


    public function monthly()
    {
        $players = User::where('type', 'player')
            ->withCount(['progress as monthly_score' => function ($query) {
                $query->where('record_date', '>=', now()->startOfMonth());
            }])
            ->orderByDesc('monthly_score')
            ->take(10)
            ->get(['id', 'first_name', 'last_name', 'photo_path']);

        return response()->json([
            'status'  => true,
            'period'  => 'monthly',
            'leaders' => $players
        ], 200);
    }


    public function yearly()
    {
        $players = User::where('type', 'player')
            ->withCount(['progress as yearly_score' => function ($query) {
                $query->where('record_date', '>=', now()->startOfYear());
            }])
            ->orderByDesc('yearly_score')
            ->take(10)
            ->get(['id', 'first_name', 'last_name', 'photo_path']);

        return response()->json([
            'status'  => true,
            'period'  => 'yearly',
            'leaders' => $players
        ], 200);
    }


    public function myRank()
    {
        $userId = auth()->id();

        $rank = User::where('type', 'player')
            ->withCount(['progress as score'])
            ->orderByDesc('score')
            ->get(['id'])
            ->search(fn($user) => $user->id === $userId);

        return response()->json([
            'status' => true,
            'rank'   => $rank !== false ? $rank + 1 : null,
        ], 200);
    }
}
