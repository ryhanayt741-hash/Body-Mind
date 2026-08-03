<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PlayerMiddleware
{

    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()->type !== 'player') {

           
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، هذا الإجراء يتطلب حساب لاعب مصرح له فقط!'
            ], 403);
        }

        return $next($request);
    }
}
