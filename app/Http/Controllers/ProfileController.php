<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UploadPhotoRequest;


class ProfileController extends Controller
{

    public function show()
    {
        $user = Auth::user();

        if ($user->photo_path) {
            $user->photo_url = asset('storage/' . $user->photo_path);
        } else {
            $user->photo_url = null;
        }

        return response()->json([
            'status' => true,
            'user'   => $user
        ], 200);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
       $user = $request->user();

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'phone'      => $request->phone,
            'gender'     => $request->gender,
            'dob'        => $request->dob,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديث البيانات الشخصية بنجاح',
            'user'    => $user
        ], 200);
    }


    public function uploadPhoto(UploadPhotoRequest $request)
    {

       $user = $request->user();

        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
        }


        $path = $request->file('photo')->store('profiles', 'public');
        $user->update(['photo_path' => $path]);

        return response()->json([
            'status'    => true,
            'message'   => 'تم رفع وتحديث الصورة الشخصية بنجاح',
            'photo_url' => asset('storage/' . $path)
        ], 200);
    }

    public function changePassword(ChangePasswordRequest $request)
    {

        $user = $request->user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'كلمة السر الحالية غير صحيحة!'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->input('password'))
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تغيير كلمة السر بنجاح، يرجى استخدامها في عملية تسجيل الدخول القادمة'
        ], 200);
    }
}
