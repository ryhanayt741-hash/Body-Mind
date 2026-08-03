<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class CoachMiddleware
{


    public function handle(Request $request, Closure $next)
    {
        if ( Auth::user()->type !== 'coach') {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، هذا الإجراء يتطلب حساب مدرب مصرح له فقط!'
            ], 403);
        }

        return $next($request);
    }
}
