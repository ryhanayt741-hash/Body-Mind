<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'status'        => true,
            'notifications' => $notifications
        ], 200);
    }


    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد الإشعار مش تبعك!'
            ], 403);
        }

        $notification->update(['state' => 'read']);

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديد الإشعار كمقروء!'
        ], 200);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('state', 'unread')
            ->update(['state' => 'read']);

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديد كل الإشعارات كمقروءة!'
        ], 200);
    }

    public function unreadCount()
    {
        $count = Notification::where('user_id', auth()->id())
            ->where('state', 'unread')
            ->count();

        return response()->json([
            'status' => true,
            'count'  => $count
        ], 200);
    }


    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد الإشعار مش تبعك!'
            ], 403);
        }

        $notification->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الإشعار بنجاح!'
        ], 200);
    }
}
