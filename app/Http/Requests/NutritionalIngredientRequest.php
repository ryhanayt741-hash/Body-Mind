<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class NutritionalIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth::user()->type, ['coach', 'admin']);
    }

    public function rules(): array
    {
        return [
            'name'               => 'required|string|max:255',
            'unit_of_measurement'=> 'nullable|string|max:255',
            'health_benefits'    => 'nullable|string',
            'calories'           => 'nullable|integer',
            'protein_content'    => 'nullable|numeric',
            'fat_content'        => 'nullable|numeric',
            'carbohydrates'      => 'nullable|numeric',
            'fiber_content'      => 'nullable|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المكون مطلوب.',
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
                'message' => 'غير مخول لإضافة مكونات غذائية!'
            ], 403)
        );
    }
}
