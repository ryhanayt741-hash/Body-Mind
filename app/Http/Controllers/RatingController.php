<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\User;
use App\Http\Requests\RateCoachRequest;
use App\Http\Requests\RateWorkoutPlanRequest;

class RatingController extends Controller
{
    // ===== إضافة تقييم للمدرب =====
    public function rateCoach(RateCoachRequest $request, User $coach)
    {
        // التحقق إن المقيَّم مدرب
        if ($coach->type !== 'coach') {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم مش مدرب!'
            ], 400);
        }


        $rating = Rating::updateOrCreate(
            [
                'player_id' => auth::id(),
                'coach_id'  => $coach->id,
                'type'      => 'coach'
            ],
            [
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة تقييمك بنجاح!',
            'rating'  => $rating
        ], 200);
    }


  public function getCoachRatings(User $coach)
  {

    $averageRating = Rating::where('coach_id', $coach->id)->where('type', 'coach')->avg('rating');
    $totalRatings  = Rating::where('coach_id', $coach->id)->where('type', 'coach')->count();

      $ratings = Rating::where('coach_id', $coach->id)
        ->where('type', 'coach')
        ->with('player:id,first_name,last_name,photo_path')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'         => true,
        'average_rating' => $averageRating ? round($averageRating, 1) : 0.0, 
        'total_ratings'  => $totalRatings,
        'ratings'        => $ratings
    ], 200);
    }


    public function rateWorkoutPlan(RateWorkoutPlanRequest $request, $planId)
    {
        $rating = Rating::updateOrCreate(
            [
                'player_id' => auth::id(),
                'coach_id'  => $request->coach_id,
                'type'      => 'workout_plan',
                'plan_id'   => $planId
            ],
            [
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return response()->json([
            'status'  => true,
            'message' => 'تم تقييم الخطة التدريبية بنجاح!',
            'rating'  => $rating
        ], 200);
    }


    public function getMyRating(User $coach)
    {
        $rating = Rating::where('player_id', auth::id())
            ->where('coach_id', $coach->id)
            ->where('type', 'coach')
            ->first();

        return response()->json([
            'status' => true,
            'rating' => $rating
        ], 200);
    }
}
