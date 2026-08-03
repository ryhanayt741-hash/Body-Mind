<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\SubscriptionHistory;
use App\Models\Subscription;
use App\Http\Requests\SubscriptionHistoryRequest;

class SubscriptionHistoryController extends Controller
{

  public function index(Subscription $subscription)
 {

    $history = SubscriptionHistory::where('subscription_id', $subscription->id)
        ->with('subscription.coach:id,first_name,last_name')
        ->latest()
        ->get();

    return response()->json([
        'status'       => true,
        'history_logs' => $history,
        'data'         => $history,
        'history'      => $history
    ], 200);
 }


  public function myHistory()
   {
    $subscriptionIds = Subscription::where('player_id', Auth::id())
        ->pluck('id');

    $history = SubscriptionHistory::whereIn('subscription_id', $subscriptionIds)
        ->with('subscription', 'trainer:id,first_name,last_name')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'  => true,
        'history' => $history
    ], 200);
    }


  public function coachHistory()
  {

    $history = SubscriptionHistory::where('trainer_id', Auth::id())
        ->with('subscription.player:id,first_name,last_name')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'  => true,
        'history' => $history
    ], 200);
    }
}
