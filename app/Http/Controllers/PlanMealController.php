<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\PlanMeal;
use App\Http\Requests\PlanMealRequest;

class PlanMealController extends Controller
{

    public function store(PlanMealRequest $request)
    {
        $planMeal = PlanMeal::create([
            'meal_id'         => $request->meal_id,
            'player_id'       => $request->player_id,
            'total_calons'    => $request->total_calons,
            'plan_start_date' => $request->plan_start_date,
            'required_water'  => $request->required_water,
            'amount'          => $request->amount,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'تم إضافة الخطة الغذائية بنجاح!',
            'planMeal' => $planMeal
        ], 201);
    }


    public function playerPlan($playerId)
    {
        $plans = PlanMeal::where('player_id', $playerId)
            ->with('meal')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'plans'  => $plans
        ], 200);
    }


    public function myPlan()
    {
        $plans = PlanMeal::where('player_id', auth::id())
            ->with('meal')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'plans'  => $plans
        ], 200);
    }


    public function update(PlanMealRequest $request, PlanMeal $planMeal)
    {
        $planMeal->update([
            'meal_id'         => $request->meal_id,
            'total_calons'    => $request->total_calons,
            'plan_start_date' => $request->plan_start_date,
            'required_water'  => $request->required_water,
            'amount'          => $request->amount,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'تم تعديل الخطة الغذائية بنجاح!',
            'planMeal' => $planMeal
        ], 200);
    }

  
    public function destroy(PlanMeal $planMeal)
    {
        $planMeal->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الخطة الغذائية بنجاح!'
        ], 200);
    }
}
