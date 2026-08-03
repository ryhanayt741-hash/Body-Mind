<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exercise;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            ['title' => 'تمرين الضغط',        'description' => 'تمرين لتقوية عضلات الصدر والذراعين'],
            ['title' => 'تمرين القرفصاء',      'description' => 'تمرين لتقوية عضلات الأرجل'],
            ['title' => 'تمرين البطن',          'description' => 'تمرين لتقوية عضلات البطن'],
            ['title' => 'تمرين الجري',          'description' => 'تمرين كارديو لتحسين اللياقة'],
            ['title' => 'تمرين الظهر',          'description' => 'تمرين لتقوية عضلات الظهر'],
            ['title' => 'تمرين الكتفين',        'description' => 'تمرين لتقوية عضلات الكتفين'],
            ['title' => 'تمرين الإطالة',        'description' => 'تمارين إطالة للمرونة'],
            ['title' => 'تمرين الدمبلز',        'description' => 'تمرين بالأوزان لتقوية الذراعين'],
            ['title' => 'تمرين القفز',          'description' => 'تمرين كارديو عالي الكثافة'],
            ['title' => 'تمرين اليوغا',         'description' => 'تمارين يوغا للاسترخاء والمرونة'],
        ];

        foreach ($exercises as $exercise) {
            Exercise::create([
                'title'       => $exercise['title'],
                'description' => $exercise['description'],
                'is_general'  => true,
            ]);
        }
    }
}
