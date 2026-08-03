<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            'gender'     => 'required|in:male,female',
            'dob'        => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'حقل الاسم الأول مطلوب.',
            'last_name.required'  => 'حقل الاسم الأخير مطلوب.',
            'phone.required'      => 'حقل رقم الهاتف مطلوب.',
            'gender.required'     => 'تحديد الجنس مطلوب.',
            'gender.in'           => 'يجب أن يكون الجنس إما male أو female.',
            'dob.required'        => 'حقل تاريخ الميلاد مطلوب.',
            'dob.date'            => 'صيغة تاريخ الميلاد غير صالحة.',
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
