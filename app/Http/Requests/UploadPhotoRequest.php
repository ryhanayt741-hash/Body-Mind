<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UploadPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'photo.required' => 'يرجى اختيار صورة أولاً.',
            'photo.image'    => 'الملف المرفوع يجب أن يكون صورة.',
            'photo.mimes'    => 'امتداد الصورة يجب أن يكون jpeg، png، أو jpg فقط.',
            'photo.max'      => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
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
