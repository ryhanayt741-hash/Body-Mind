<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\HealthInfo;
use App\Http\Requests\HealthInfoRequest;

class HealthInfoController extends Controller
{

   public function index()
   {
    $healthInfo = HealthInfo::where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'      => true,
        'health_info' => $healthInfo
    ], 200);
    }


    public function store(HealthInfoRequest $request)
    {
        $healthInfo = HealthInfo::create([
            'user_id'     => auth::id(),
            'weight'      => $request->weight,
            'height'      => $request->height,
            'record_date' => $request->record_date,
            'note'        => $request->note,
        ]);

        return response()->json([
            'status'      => true,
            'message'     => 'تم إضافة البيانات الصحية بنجاح!',
            'health_info' => $healthInfo
        ], 201);
    }


    public function latest()
    {
        $healthInfo = HealthInfo::where('user_id', auth::id())
            ->latest()
            ->first();

        return response()->json([
            'status'      => true,
            'health_info' => $healthInfo
        ], 200);
    }


    public function destroy(HealthInfo $healthInfo)
    {
        if ($healthInfo->user_id !== auth::id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاي البيانات مش تبعتك!'
            ], 403);
        }

        $healthInfo->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف البيانات الصحية بنجاح!'
        ], 200);
    }
}
