<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class HealthInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'weight'      => 'nullable|numeric',
            'height'      => 'nullable|numeric',
            'record_date' => 'required|date',
            'note'        => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'record_date.required' => 'تاريخ التسجيل مطلوب.',
            'weight.numeric'       => 'الوزن يجب أن يكون رقماً.',
            'height.numeric'       => 'الطول يجب أن يكون رقماً.',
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
