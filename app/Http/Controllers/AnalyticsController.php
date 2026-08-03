<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Transaction;
use App\Models\UserProgress;
use App\Models\Subscription;


class AnalyticsController extends Controller
{
    public function playerStats()
    {


    $user =auth()->user();

        $weightProgress = UserProgress::where('user_id', $user->id)
            ->orderBy('record_date')
            ->get(['weight', 'record_date']);

        $currentMonthProgress = UserProgress::where('user_id', $user->id)
            ->whereMonth('record_date', now()->month)
            ->count();

        $commitmentRate = round(
            ($currentMonthProgress / now()->daysInMonth) * 100, 1
        );

        $transactions = Transaction::whereHas('wallet', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->latest()->take(5)->get();

        return response()->json([
            'status' => true,
            'data'   => [
                'weight_progress'     => $weightProgress,
                'commitment_rate'     => $commitmentRate . '%',
                'recent_transactions' => $transactions,
            ]
        ], 200);
    }

    public function coachStats()
    {

    $user = auth()->user();

        $activePlayers = Subscription::where('coach_id', $user->id)
            ->where('state', 'approved')
            ->count();

        $totalEarnings = Transaction::whereHas('wallet', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('transaction_type', 'transfer')->sum('amount');

        $recentTransactions = Transaction::whereHas('wallet', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->latest()->take(5)->get();

        return response()->json([
            'status' => true,
            'data'   => [
                'active_players'      => $activePlayers,
                'total_earnings'      => $totalEarnings,
                'recent_transactions' => $recentTransactions,
            ]
        ], 200);
    }

    public function adminStats()
    {
        return response()->json([
            'status' => true,
            'data'   => [
                'total_users'        => User::count(),
                'total_players'      => User::where('type', 'player')->count(),
                'total_coaches'      => User::where('type', 'coach')->count(),
                'banned_users'       => User::where('is_banned', true)->count(),
                'total_transactions' => Transaction::sum('amount'),
            ]
        ], 200);
    }
}
