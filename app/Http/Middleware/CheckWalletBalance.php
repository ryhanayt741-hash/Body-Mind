<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckWalletBalance
{

    public function handle(Request $request, Closure $next)
    {
        $wallet = $request->user()->wallet;

        if (!$wallet) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لا توجد محفظة رقمية مسجلة لهذا الحساب!'
            ], 404);
        }
        $amount = $request->input('amount');
        if ($wallet->balance < $amount) {
            return response()->json([
                'status'  => false,
                'message' => 'رصيدك الحالي غير كافٍ لإتمام هذه العملية، يرجى شحن المحفظة أولاً.'
            ], 422);
        }

        return $next($request);
    }
}
