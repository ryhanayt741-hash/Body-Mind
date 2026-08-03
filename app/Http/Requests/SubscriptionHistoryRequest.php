<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SubscriptionHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth::user()->type === 'coach';
    }

    public function rules(): array
    {
        return [
            'subscription_id' => 'required|exists:subscriptions,id',
            'payment_details' => 'nullable|string',
            'payment_amount'  => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'subscription_id.required' => 'معرف الاشتراك مطلوب.',
            'subscription_id.exists'   => 'الاشتراك غير موجود.',
            'payment_amount.required'  => 'مبلغ الدفع مطلوب.',
            'payment_amount.numeric'   => 'مبلغ الدفع يجب أن يكون رقماً.',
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
                'message' => 'فقط المدربين يقدرون يضيفون سجلات الاشتراك!'
            ], 403)
        );
    }
}
