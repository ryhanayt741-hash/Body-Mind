<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PrivateCoachRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth::user()->type === 'player';
    }

    public function rules(): array
    {
        return [
            'coach_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'coach_id.required' => 'معرف المدرب مطلوب.',
            'coach_id.exists'   => 'المدرب غير موجود.',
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

    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'فقط اللاعبين يقدرون يطلبون مدرب خاص!'
            ], 403)
        );
    }
}
