<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RateWorkoutPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        
        return auth::user()->type === 'player';
    }

    public function rules(): array
    {
        return [
            'rating'   => 'required|numeric|min:1|max:5',
            'comment'  => 'nullable|string|max:500',
            'coach_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required'   => 'التقييم مطلوب.',
            'rating.numeric'    => 'التقييم يجب أن يكون رقماً.',
            'rating.min'        => 'التقييم يجب أن يكون 1 على الأقل.',
            'rating.max'        => 'التقييم يجب أن لا يتجاوز 5.',
            'comment.max'       => 'التعليق يجب أن لا يتجاوز 500 حرف.',
            'coach_id.required' => 'معرف المدرب مطلوب.',
            'coach_id.exists'   => 'المدرب غير موجود.',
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
                'message' => 'فقط اللاعبين يقدرون يقيّمون الخطط!'
            ], 403)
        );
    }
}
