<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\BlockUserRequest;

class BlockController extends Controller
{
    public function block(BlockUserRequest $request)
    {
        $blockerId = auth()->id();
        $blockedId = $request->blocked_id;


        if ($blockerId === $blockedId) {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكنك حظر نفسك!'
            ], 400);
        }


        $exists = Block::where('blocker_id', $blockerId)
            ->where('blocked_id', $blockedId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم محظور مسبقاً!'
            ], 400);
        }

        Block::create([
            'blocker_id' => $blockerId,
            'blocked_id' => $blockedId,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم حظر المستخدم بنجاح!'
        ], 200);
    }

    public function unblock(BlockUserRequest $request)
    {
        $block = Block::where('blocker_id', auth()->id())
            ->where('blocked_id', $request->blocked_id)
            ->first();

        if (!$block) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد المستخدم مش محظور!'
            ], 404);
        }

        $block->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم إلغاء الحظر بنجاح!'
        ], 200);
    }

   public function blockedList()
   {

        $blockedUsers = Block::where('blocker_id', Auth()->id())
        ->with('blocked:id,first_name,last_name,photo_path')
        ->paginate(10);

        return response()->json([
        'status'        => true,
        'blocked_users' => $blockedUsers->items(),
        'pagination'    => [
            'current_page' => $blockedUsers->currentPage(),
            'last_page'    => $blockedUsers->lastPage(),
            'per_page'     => $blockedUsers->perPage(),
            'total'        => $blockedUsers->total(),
        ]
        ], 200);
    }

    public function isBlocked(User $user)
    {
        $isBlocked = Block::where('blocker_id', auth()->id())
            ->where('blocked_id', $user->id)
            ->exists();

        return response()->json([
            'status'     => true,
            'is_blocked' => $isBlocked
        ], 200);
    }
}
