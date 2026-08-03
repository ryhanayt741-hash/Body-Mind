<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class MealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth::user()->type, ['coach', 'admin']);
    }

    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'photo_path'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'categories'     => 'nullable|string',
            'total_calories' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'اسم الوجبة مطلوب.',
            'photo_path.image'     => 'الملف يجب أن يكون صورة.',
            'total_calories.integer' => 'السعرات يجب أن تكون رقماً.',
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
                'message' => 'غير مخول لإضافة وجبات!'
            ], 403)
        );
    }
}
