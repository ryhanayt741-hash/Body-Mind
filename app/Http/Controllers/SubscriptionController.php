<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Notification;
use App\Http\Requests\SubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;

class SubscriptionController extends Controller
{
    public function subscribe(SubscriptionRequest $request)
    {

        $user = auth::user();

        $exists = Subscription::where('player_id', $user->id)
            ->where('coach_id', $request->input('coach_id'))
            ->whereIn('state', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'عندك اشتراك موجود مسبقاً مع هاد المدرب!'
            ], 400);
        }

        $subscription = Subscription::create([
            'player_id'  => $user->id,
            'coach_id'   => $request->input('coach_id'),
            'trainer_id' => $request->input('coach_id'),
            'order_date' => now(),
            'state'      => 'pending',
        ]);


        Notification::create([
            'user_id'     => $request->input('coach_id'),
            'title'       => 'طلب اشتراك جديد!',
            'content'     => 'لديك طلب اشتراك جديد من لاعب، يرجى المراجعة والرد.',
            'state'       => 'unread',
            'create_date' => now(),
            'send_time'   => now(),
        ]);

        return response()->json([
            'status'       => true,
            'message'      => 'تم إرسال طلب الاشتراك بنجاح!',
            'subscription' => $subscription
        ], 201);
    }


    public function updateState(UpdateSubscriptionRequest $request, Subscription $subscription)
    {

        $user = auth::user();

        if ($subscription->coach_id !== $user->id) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد الاشتراك مش تبعك!'
            ], 403);
        }

        $subscription->update(['state' => $request->input('state')]);

        if ($request->input('state') === 'approved') {
            $playerWallet = Wallet::where('user_id', $subscription->player_id)->first();
            $coachWallet  = Wallet::where('user_id', $subscription->coach_id)->first();

            if (!$playerWallet || $playerWallet->balance < 50) {
                return response()->json([
                    'status'  => false,
                    'message' => 'رصيد اللاعب غير كافٍ!'
                ], 422);
            }


            $playerWallet->decrement('balance', 50);
            Transaction::create([
                'wallet_id'        => $playerWallet->id,
                'amount'           => 50,
                'transaction_type' => 'payment',
                'transaction_date' => now(),
                'description'      => 'دفع اشتراك للمدرب'
            ]);


            $coachWallet->increment('balance', 50);
            Transaction::create([
                'wallet_id'        => $coachWallet->id,
                'amount'           => 50,
                'transaction_type' => 'transfer',
                'transaction_date' => now(),
                'description'      => 'استلام رسوم اشتراك'
            ]);

            $subscription->update([
                'start_date' => now(),
                'end_date'   => now()->addMonth(),
            ]);


            Notification::create([
                'user_id'     => $subscription->player_id,
                'title'       => '🎉 تم قبول اشتراكك!',
                'content'     => 'تم قبول طلب اشتراكك من قبل المدرب. تم خصم $50 من محفظتك. يمكنك البدء الآن!',
                'state'       => 'unread',
                'create_date' => now(),
                'send_time'   => now(),
            ]);

        } else {

            Notification::create([
                'user_id'     => $subscription->player_id,
                'title'       => 'تم رفض اشتراكك',
                'content'     => 'للأسف تم رفض طلب اشتراكك. يمكنك التواصل مع مدرب آخر.',
                'state'       => 'unread',
                'create_date' => now(),
                'send_time'   => now(),
            ]);
        }

        return response()->json([
            'status'       => true,
            'message'      => $request->input('state') === 'approved' ? 'تم قبول الاشتراك!' : 'تم رفض الاشتراك!',
            'subscription' => $subscription
        ], 200);
    }
    public function mySubscriptions()
    {
    $user = Auth::user();


    $subscriptions = Subscription::where('player_id', $user->id)
        ->with('coach:id,first_name,last_name,photo_path')
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'        => true,
        'subscriptions' => $subscriptions
        ], 200);
    }


   public function coachSubscriptions()
   {
    $user = Auth::user();

    $subscriptions = Subscription::where('coach_id', $user->id)
        ->with('player:id,first_name,last_name,photo_path') 
        ->latest()
        ->paginate(10);

    return response()->json([
        'status'        => true,
        'subscriptions' => $subscriptions
    ], 200);
   }


    public function cancel(Subscription $subscription)
    {

        $user = auth::user();

        if ($subscription->player_id !== $user->id) {
            return response()->json([
                'status'  => false,
                'message' => 'هاد الاشتراك مش تبعك!'
            ], 403);
        }

        $subscription->update(['state' => 'cancelled']);


        Notification::create([
            'user_id'     => $subscription->coach_id,
            'title'       => 'تم إلغاء اشتراك',
            'content'     => 'قام أحد اللاعبين بإلغاء اشتراكه.',
            'state'       => 'unread',
            'create_date' => now(),
            'send_time'   => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إلغاء الاشتراك بنجاح!'
        ], 200);
    }
}
