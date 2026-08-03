<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
            'phone'      => 'required|string|max:20',
            'gender'     => 'required|in:male,female',
            'dob'        => 'required|date',
            'type'       => 'required|in:player,coach',
        ];
    }

  
    public function messages()
    {
        return [
            'first_name.required' => 'الاسم الأول مطلوب',
            'last_name.required'  => 'الاسم الأخير مطلوب',
            'email.required'      => 'الإيميل مطلوب',
            'email.unique'        => 'الإيميل مستخدم من قبل',
            'password.required'   => 'كلمة السر مطلوبة',
            'password.min'        => 'كلمة السر 8 أحرف على الأقل',
            'password.confirmed'  => 'كلمة السر غير متطابقة',
            'phone.required'      => 'رقم الهاتف مطلوب',
            'gender.required'     => 'الجنس مطلوب',
            'dob.required'        => 'تاريخ الميلاد مطلوب',
            'type.required'       => 'نوع الحساب مطلوب',
            'type.in'             => 'نوع الحساب غير صحيح',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'بيانات غير صحيحة',
                'errors'  => $validator->errors()
            ], 422)
        );
    }
}
