<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth::user()->type, ['coach', 'admin']);
    }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'image_path'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'video_url'        => 'nullable|url',
            'is_general'       => 'nullable|boolean',
            'reps'             => 'nullable|integer',
            'sets'             => 'nullable|integer',
            'duration_seconds' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'عنوان التمرين مطلوب.',
            'image_path.image' => 'الملف يجب أن يكون صورة.',
            'video_url.url'    => 'رابط الفيديو غير صحيح.',
            'reps.integer'     => 'عدد التكرارات يجب أن يكون رقماً.',
            'sets.integer'     => 'عدد المجموعات يجب أن يكون رقماً.',
            'duration_seconds.integer' => 'المدة يجب أن تكون رقماً.',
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
                'message' => 'غير مخول لإضافة تمارين!'
            ], 403)
        );
    }
}
