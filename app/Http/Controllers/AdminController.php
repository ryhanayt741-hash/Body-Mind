<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Announcement;
use App\Http\Requests\StoreAnnouncementRequest;

class AdminController extends Controller
{
   public function index()
{
    $totalUsers   = User::count();
    $totalPlayers = User::where('type', 'player')->count();
    $totalCoaches = User::where('type', 'coach')->count();
    $latestUsers  = User::latest()->take(10)->get();

    return response()->json([
        'status'        => true,
        'total_users'   => $totalUsers,
        'total_players' => $totalPlayers,
        'total_coaches' => $totalCoaches,
        'latest_users'  => $latestUsers
    ], 200);
}
    public function users()
    {
        $users = User::latest()->paginate(10);

        return response()->json([
            'status' => true,
            'users'  => $users
        ], 200);
    }


    public function banUser(User $user)
    {

        if ($user->type === 'admin') {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكن حظر المدير العام للنظام!'
            ], 403);
        }

        $user->update(['is_banned' => true]);

        return response()->json([
            'status'  => true,
            'message' => 'تم حظر المستخدم بنجاح وتقييد وصوله للتطبيق'
        ], 200);
    }

    public function unbanUser(User $user)
    {
        $user->update(['is_banned' => false]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إلغاء حظر المستخدم وتفعيل حسابه بنجاح'
        ], 200);
    }


   public function announcements()
   {
        $announcements = Announcement::latest()->paginate(10);

        return response()->json([
           'status'        => true,
           'announcements' => $announcements
        ], 200);
   }



public function storeAnnouncement(StoreAnnouncementRequest $request)
{
    $user = $request->user();

    $announcement = Announcement::create([
        'user_id' => $user->id,
        'title'   => $request->input('title'),
        'content' => $request->input('content'),
        'status'  => 'active',
    ]);

    return response()->json([
        'status'       => true,
        'message'      => 'تم إضافة الإعلان بنجاح!',
        'announcement' => $announcement
    ], 201);
}


    public function destroyAnnouncement(Announcement $announcement)
    {
      $announcement->delete();

      return response()->json([
        'status'  => true,
        'message' => 'تم حذف الإعلان بنجاح!'
      ], 200);
    }
}
