<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth::user()->type === 'coach';
    }

    public function rules(): array
    {
        return [
            'state' => 'required|in:approved,rejected',
        ];
    }

    public function messages(): array
    {
        return [
            'state.required' => 'حالة الاشتراك مطلوبة.',
            'state.in'       => 'حالة الاشتراك يجب أن تكون approved أو rejected.',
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
                'message' => 'فقط المدربين يقدرون يقبلون أو يرفضون الاشتراك!'
            ], 403)
        );
    }
}
