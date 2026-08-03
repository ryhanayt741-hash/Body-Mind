<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\DepositRequest;
use App\Http\Requests\WithdrawRequest;
use App\Http\Requests\PayRequest;
use App\Http\Requests\TransferRequest;

class WalletController extends Controller
{

    public function deposit(DepositRequest $request)
    {

        $user = Auth()->user();

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0, 'currency' => 'USD']
        );

        $wallet->increment('balance', $request->input('amount'));
        $wallet->update(['last_update' => now()]);

        Transaction::create([
            'wallet_id'        => $wallet->id,
            'amount'           => $request->input('amount'),
            'transaction_type' => 'deposit',
            'transaction_date' => now(),
            'description'      => 'شحن رصيد عبر التطبيق'
        ]);

        return response()->json([
            'status'      => true,
            'message'     => 'تم شحن الرصيد بنجاح!',
            'new_balance' => $wallet->balance
        ], 200);
    }


    public function withdraw(WithdrawRequest $request)
    {

        $user = Auth::user();

        $wallet = Wallet::where('user_id', $user->id)->first();

        if (!$wallet || $wallet->balance < $request->input('amount')) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، رصيدك الحالي غير كافٍ لإتمام عملية السحب!'
            ], 422);
        }

        $wallet->decrement('balance', $request->input('amount'));
        $wallet->update(['last_update' => now()]);

        Transaction::create([
            'wallet_id'        => $wallet->id,
            'amount'           => $request->input('amount'),
            'transaction_type' => 'withdrawal',
            'transaction_date' => now(),
            'description'      => 'سحب أموال من المحفظة'
        ]);

        return response()->json([
            'status'            => true,
            'message'           => 'تم سحب المبلغ بنجاح!',
            'remaining_balance' => $wallet->balance
        ], 200);
    }


    public function balance()
    {
        $user = Auth()->user();

        $wallet = Wallet::where('user_id', $user->id)->first();

        return response()->json([
            'status'   => true,
            'balance'  => $wallet ? $wallet->balance : 0,
            'currency' => $wallet ? $wallet->currency : 'USD'
        ], 200);
    }


    public function pay(PayRequest $request)
    {
       $user = Auth()->user();

        $wallet = Wallet::where('user_id', $user->id)->first();

        $wallet->decrement('balance', $request->input('amount'));
        $wallet->update(['last_update' => now()]);

        Transaction::create([
            'wallet_id'        => $wallet->id,
            'amount'           => $request->input('amount'),
            'transaction_type' => 'payment',
            'transaction_date' => now(),
            'description'      => 'دفع قيمة اشتراك في باقة رياضية'
        ]);

        return response()->json([
            'status'      => true,
            'message'     => 'تم دفع قيمة الاشتراك بنجاح!',
            'new_balance' => $wallet->balance
        ], 200);
    }


    public function transfer(TransferRequest $request)
    {
        $user = Auth::user();

        if ($user->id == $request->input('coach_id')) {
            return response()->json([
                'status'  => false,
                'message' => 'لا يمكنك تحويل أموال إلى حسابك الشخصي!'
            ], 422);
        }

        DB::transaction(function () use ($request, $user) {

            $playerWallet = Wallet::where('user_id', $user->id)->first();
            $playerWallet->decrement('balance', $request->input('amount'));
            $playerWallet->update(['last_update' => now()]);

            Transaction::create([
                'wallet_id'        => $playerWallet->id,
                'amount'           => $request->input('amount'),
                'transaction_type' => 'transfer',
                'transaction_date' => now(),
                'description'      => 'تحويل مالي للمدرب'
            ]);

            $coachWallet = Wallet::firstOrCreate(
                ['user_id' => $request->input('coach_id')],
                ['balance' => 0, 'currency' => 'USD']
            );
            $coachWallet->increment('balance', $request->input('amount'));
            $coachWallet->update(['last_update' => now()]);

            Transaction::create([
                'wallet_id'        => $coachWallet->id,
                'amount'           => $request->input('amount'),
                'transaction_type' => 'transfer',
                'transaction_date' => now(),
                'description'      => 'استلام تحويل مالي من لاعب'
            ]);
        });

        return response()->json([
            'status'  => true,
            'message' => 'تم تحويل المبلغ للمدرب بنجاح وتحديث المحافظ المعنية!'
        ], 200);
    }


    public function history()
    {

        $user = Auth::user();

        $wallet = Wallet::where('user_id', $user->id)->first();

        if (!$wallet) {
            return response()->json([
                'status'       => true,
                'transactions' => []
            ], 200);
        }

        $transactions = Transaction::where('wallet_id', $wallet->id)
            ->latest()
            ->get();

        return response()->json([
            'status'       => true,
            'transactions' => $transactions
        ], 200);
    }
}
