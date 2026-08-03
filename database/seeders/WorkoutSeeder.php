<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workout;
use App\Models\Exercise;

class WorkoutSeeder extends Seeder
{
    public function run(): void
    {
        $workouts = [
            [
                'name'        => 'خطة المبتدئين',
                'description' => 'خطة تدريبية للمبتدئين',
                'level'       => 'beginner',
                'goal'        => 'اللياقة العامة',
                'duration'    => 30,
            ],
            [
                'name'        => 'خطة المتوسطين',
                'description' => 'خطة تدريبية للمستوى المتوسط',
                'level'       => 'intermediate',
                'goal'        => 'بناء العضلات',
                'duration'    => 45,
            ],
            [
                'name'        => 'خطة المتقدمين',
                'description' => 'خطة تدريبية للمتقدمين',
                'level'       => 'advanced',
                'goal'        => 'زيادة القوة',
                'duration'    => 60,
            ],
        ];

        foreach ($workouts as $workoutData) {
            $workout = Workout::create($workoutData);
            $exercises = Exercise::inRandomOrder()->take(3)->get();
            foreach ($exercises as $exercise) {
                $workout->exercises()->attach($exercise->id, [
                    'reps'             => rand(10, 15),
                    'sets'             => rand(3, 5),
                    'duration_seconds' => rand(30, 60),
                ]);
            }
        }
    }
}
