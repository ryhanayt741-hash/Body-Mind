<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutExercise extends Model
{
    // هنا نخبر لارافيل باسم الجدول في قاعدة البيانات لأنه يحتوي على underscore
    protected $table = 'workout_exercises';

    // السماح بتعبئة هذه الحقول تلقائياً لمنع أخطاء الحماية (Mass Assignment)
    protected $fillable = [
        'workout_id',
        'exercise_id',
        'reps',
        'sets',
        'duration_seconds',
    ];
}
