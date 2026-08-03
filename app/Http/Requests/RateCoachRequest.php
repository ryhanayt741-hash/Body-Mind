<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RateCoachRequest extends FormRequest
{
    public function authorize(): bool
    {
        // فقط اللاعبين يقدرون يقيّمون
        return auth::user()->type === 'player';
    }

    public function rules(): array
    {
        return [
            'rating'  => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'التقييم مطلوب.',
            'rating.numeric'  => 'التقييم يجب أن يكون رقماً.',
            'rating.min'      => 'التقييم يجب أن يكون 1 على الأقل.',
            'rating.max'      => 'التقييم يجب أن لا يتجاوز 5.',
            'comment.max'     => 'التعليق يجب أن لا يتجاوز 500 حرف.',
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

    // ===== إرجاع JSON لو مش مخول =====
    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'فقط اللاعبين يقدرون يقيّمون المدربين!'
            ], 403)
        );
    }
}
