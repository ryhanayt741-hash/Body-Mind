<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Exceptions\HttpResponseException;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'amount'   => 'required|numeric|min:1',
            'coach_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required'   => 'المبلغ مطلوب.',
            'amount.numeric'    => 'المبلغ يجب أن يكون رقماً.',
            'amount.min'        => 'المبلغ يجب أن يكون أكبر من صفر.',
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
}
