<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'حقل كلمة السر الحالية مطلوب.',
            'password.required'         => 'حقل كلمة السر الجديدة مطلوب.',
            'password.min'              => 'كلمة السر الجديدة يجب ألا تقل عن 8 محارف.',
            'password.confirmed'        => 'تأكيد كلمة السر الجديدة غير متطابق.',
        ];
    }

    // ===== إرجاع JSON بدل redirect =====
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