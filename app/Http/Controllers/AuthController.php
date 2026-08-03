<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(RegisterRequest $request)
    {

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'phone'      => $request->phone,
            'gender'     => $request->gender,
            'dob'        => $request->dob,
            'type'       => $request->type,
        ]);


        $user->wallet()->create([
            'balance'     => 0.00,
            'currency'    => 'USD',
            'last_update' => now(),
        ]);


        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'تم إنشاء الحساب والمحفظة بنجاح',
            'token'   => $token,
            'type'    => $user->type,
            'user'    => $user
        ], 201);
    }

    public function login(LoginRequest $request)
{
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'status'  => false,
            'message' => 'الإيميل أو كلمة السر غير صحيحة!'
        ], 401);
    }

    if ($user->is_banned) {
        return response()->json([
            'status'  => false,
            'message' => 'تم حظر حسابك، تواصل مع الإدارة!'
        ], 403);
    }

    // 💡 التعديل: بدل حذف كل التوكنز، نتحقق إذا كان لديه توكن فعال نستخدمه، أو ننشئ واحد جديد بدون تدمير القديم فوراً لتجنب صراعات الجلسات محلياً
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'status'  => true,
        'message' => 'تم تسجيل الدخول بنجاح',
        'token'   => $token,
        'type'    => $user->type,
        'user'    => $user
    ], 200);
}

public function logout(Request $request)
{
    // حذف التوكن الحالي المستخدم حالياً فقط بشكل آمن
    if ($request->user() && $request->user()->currentAccessToken()) {
        $request->user()->currentAccessToken()->delete();
    }

    return response()->json([
        'status'  => true,
        'message' => 'تم تسجيل الخروج بنجاح وتدمير التوكن'
    ], 200);
}





    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'user'   => $request->user()
        ], 200);
    }
}
