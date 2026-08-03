<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TrainingSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth::user()->type === 'coach';
    }

    public function rules(): array
    {
        return [
            'title'      => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time'   => 'required|date|after:start_time',
            'duration'   => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'عنوان الجلسة مطلوب.',
            'start_time.required' => 'وقت البداية مطلوب.',
            'end_time.required'   => 'وقت النهاية مطلوب.',
            'end_time.after'      => 'وقت النهاية يجب أن يكون بعد وقت البداية.',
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
                'message' => 'فقط المدربين يقدرون يضيفون جلسات!'
            ], 403)
        );
    }
}
