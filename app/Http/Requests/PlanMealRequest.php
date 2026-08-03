<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PlanMealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth::user()->type === 'coach';
    }

    public function rules(): array
    {
        return [
            'meal_id'         => 'required|exists:meals,id',
            'player_id'       => 'required|exists:users,id',
            'total_calons'    => 'nullable|integer',
            'plan_start_date' => 'required|date',
            'required_water'  => 'nullable|numeric',
            'amount'          => 'nullable|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'meal_id.required'         => 'الوجبة مطلوبة.',
            'meal_id.exists'           => 'الوجبة غير موجودة.',
            'player_id.required'       => 'اللاعب مطلوب.',
            'player_id.exists'         => 'اللاعب غير موجود.',
            'plan_start_date.required' => 'تاريخ بداية الخطة مطلوب.',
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
                'message' => 'فقط المدربين يقدرون يضيفون خطط غذائية!'
            ], 403)
        );
    }
}
