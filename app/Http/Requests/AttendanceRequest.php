<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {

        $user = auth::user();
        return $user && $user->type === 'coach';
    }

    public function rules(): array
    {
        return [
            'session_id' => 'required|exists:training_sessions,id',
            'user_id'    => 'required|exists:users,id',
            'status'     => 'required|in:present,absent',
        ];
    }

    public function messages(): array
    {
        return [
            'session_id.required' => 'معرف الجلسة مطلوب.',
            'session_id.exists'   => 'الجلسة غير موجودة.',
            'user_id.required'    => 'معرف المستخدم مطلوب.',
            'user_id.exists'      => 'المستخدم غير موجود.',
            'status.required'     => 'حالة الحضور مطلوبة.',
            'status.in'           => 'حالة الحضور يجب أن تكون present أو absent.',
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
                'message' => 'فقط المدربين يقدرون يسجلون الحضور!'
            ], 403)
        );
    }
}
