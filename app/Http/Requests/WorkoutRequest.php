<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class WorkoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth::user()->type, ['coach', 'admin']);
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'level'       => 'nullable|string|max:255',
            'goal'        => 'nullable|string|max:255',
            'duration'    => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الخطة التدريبية مطلوب.',
            'duration.integer' => 'المدة يجب أن تكون رقماً.',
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
                'message' => 'غير مخول لإضافة خطط تدريبية!'
            ], 403)
        );
    }
}
