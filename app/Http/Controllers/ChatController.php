<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Talk;
use App\Models\Message;
use App\Models\Block;
use App\Models\User;
use App\Http\Requests\SendMessageRequest;

class ChatController extends Controller
{
   
    public function createTalk(User $user)
    {
        $authUser = auth()->user();

        // تجميع شروط الـ OR داخل شرط where رئيسي لحماية الاستعلام
        $isBlocked = Block::where(function ($query) use ($authUser, $user) {
            $query->where(function ($q) use ($authUser, $user) {
                $q->where('blocker_id', $authUser->id)->where('blocked_id', $user->id);
            })->orWhere(function ($q) use ($authUser, $user) {
                $q->where('blocker_id', $user->id)->where('blocked_id', $authUser->id);
            });
        })->exists();

        if ($isBlocked) {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكنك التواصل مع هذا المستخدم!'
            ], 403);
        }

        $coachId  = $authUser->type === 'coach' ? $authUser->id : $user->id;
        $playerId = $authUser->type === 'player' ? $authUser->id : $user->id;

        $talk = Talk::firstOrCreate([
            'coach_id'  => $coachId,
            'player_id' => $playerId,
        ]);

        return response()->json([
            'status' => true,
            'talk'   => $talk
        ], 200);
    }

    public function sendMessage(SendMessageRequest $request)
    {
        $authUser = auth()->user();
        $talk = Talk::find($request->talk_id);

        if ($talk->coach_id !== $authUser->id && $talk->player_id !== $authUser->id) {
            return response()->json([
                'status'  => false,
                'message' => 'أنت لست جزءاً من هذه المحادثة!'
            ], 403);
        }

        $otherUserId = $talk->coach_id === $authUser->id ? $talk->player_id : $talk->coach_id;

        // تجميع شروط الحظر لحماية الاستعلام
        $isBlocked = Block::where(function ($query) use ($authUser, $otherUserId) {
            $query->where(function ($q) use ($authUser, $otherUserId) {
                $q->where('blocker_id', $authUser->id)->where('blocked_id', $otherUserId);
            })->orWhere(function ($q) use ($authUser, $otherUserId) {
                $q->where('blocker_id', $otherUserId)->where('blocked_id', $authUser->id);
            });
        })->exists();

        if ($isBlocked) {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكنك إرسال رسائل لهذا المستخدم!'
            ], 403);
        }

        $message = Message::create([
            'talk_id'      => $talk->id,
            'sender_id'    => $authUser->id,
            'content'      => $request->input('content'),
            'massages_bit' => false,
            'is_deleted'   => false,
        ]);

        broadcast(new \App\Events\MessageSent($message))->toOthers();

        return response()->json([
            'status'  => true,
            'message' => $message
        ], 201);
    }

    public function getMessages(Talk $talk)
    {
        $authUser = auth()->user();

        if ($talk->coach_id !== $authUser->id && $talk->player_id !== $authUser->id) {
            return response()->json([
                'status'  => false,
                'message' => 'أنت لست جزءاً من هذه المحادثة!'
            ], 403);
        }

        // جلب الرسائل بترتيب تصاعدي (من الأقدم للأحدث) لتعرض بشكل صحيح في الشات السفلي
        $messages = Message::where('talk_id', $talk->id)
            ->where('is_deleted', false)
            ->with('sender:id,first_name,last_name,photo_path')
            ->oldest()
            ->get();

        // تحديث حالة القراءة للرسائل المستقبلة
        Message::where('talk_id', $talk->id)
            ->where('sender_id', '!=', $authUser->id)
            ->update(['massages_bit' => true]);

        return response()->json([
            'status'   => true,
            'messages' => $messages
        ], 200);
    }

    public function getMyTalks()
    {
        $authUser = auth()->user();

        // جلب المحادثات مع بيانات الطرف الآخر بشكل صريح لكي نتمكن من عرض الاسم والصورة في فلاتر
        if ($authUser->type === 'coach') {
            $talks = Talk::where('coach_id', $authUser->id)
                ->with('player:id,first_name,last_name,photo_path')
                ->latest()
                ->paginate(10);
        } else {
            $talks = Talk::where('player_id', $authUser->id)
                ->with('coach:id,first_name,last_name,photo_path')
                ->latest()
                ->paginate(10);
        }

        return response()->json([
            'status' => true,
            'talks'  => $talks
        ], 200);
    }

    public function deleteMessage(Message $message)
    {
        $authUser = auth()->user();

        if ($message->sender_id !== $authUser->id) {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكنك حذف رسالة شخص آخر!'
            ], 403);
        }

        $message->update(['is_deleted' => true]);

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف الرسالة بنجاح!'
        ], 200);
    }
}
