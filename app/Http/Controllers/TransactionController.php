<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;

class TransactionController extends Controller
{

    public function index()
    {

        $wallet = Wallet::where('user_id', Auth::id())->first();


        if (!$wallet) {
            return response()->json([
                'status'  => false,
                'message' => 'لا توجد محفظة رقمية مسجلة لهذا المستخدم في النظام'
            ], 404);
        }


        $transactions = Transaction::where('wallet_id', $wallet->id)
    ->latest()
    ->paginate(10);

    return response()->json([
    'status'       => true,
    'wallet_id'    => $wallet->id,
    'transactions' => $transactions->items(),
    'pagination'   => [
        'current_page' => $transactions->currentPage(),
        'last_page'    => $transactions->lastPage(),
        'per_page'     => $transactions->perPage(),
        'total'        => $transactions->total(),
    ]
    ], 200);
    }
}
