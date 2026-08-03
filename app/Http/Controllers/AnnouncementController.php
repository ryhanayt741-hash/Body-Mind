<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\HideAnnouncementRequest;

class AnnouncementController extends Controller
{

   public function index()
   {

    $hiddenIds = DB::table('hidden_announcements')
        ->where('user_id', Auth::id())
        ->pluck('announcement_id');


    $announcements = Announcement::where('status', 'active')
        ->whereNotIn('id', $hiddenIds)
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'        => true,
        'announcements' => $announcements
    ], 200);
    }

    public function hide(HideAnnouncementRequest $request)
    {
        $exists = DB::table('hidden_announcements')
            ->where('user_id', auth::id())
            ->where('announcement_id', $request->announcement_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد الإعلان مخفي مسبقاً!'
            ], 400);
        }

        DB::table('hidden_announcements')->insert([
            'user_id'         => auth::id(),
            'announcement_id' => $request->announcement_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إخفاء الإعلان بنجاح!'
        ], 200);
    }

    public function show(int $announcementId)
    {
        DB::table('hidden_announcements')
            ->where('user_id', auth::id())
            ->where('announcement_id', $announcementId)
            ->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم إظهار الإعلان بنجاح!'
        ], 200);
    }
}
