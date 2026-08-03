<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'talk_id' => 'required|exists:talks,id',
            'content' => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'talk_id.required' => 'معرف المحادثة مطلوب.',
            'talk_id.exists'   => 'المحادثة غير موجودة.',
            'content.required' => 'محتوى الرسالة مطلوب.',
            'content.max'      => 'الرسالة يجب أن لا تتجاوز 1000 حرف.',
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
