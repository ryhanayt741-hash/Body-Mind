<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => 'required|email|exists:users,email',
            'token'    => 'required|string',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'الإيميل مطلوب.',
            'email.exists'      => 'هاد الإيميل غير موجود!',
            'token.required'    => 'رمز التحقق مطلوب.',
            'password.required' => 'كلمة السر مطلوبة.',
            'password.min'      => 'كلمة السر 8 أحرف على الأقل.',
            'password.confirmed'=> 'كلمة السر غير متطابقة.',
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
