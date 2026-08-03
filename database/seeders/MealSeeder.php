<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meal;

class MealSeeder extends Seeder
{
    public function run(): void
    {
        $meals = [
            [
                'title'          => 'وجبة الإفطار الصحية',
                'description'    => 'وجبة إفطار متوازنة وصحية',
                'categories'     => 'إفطار',
                'total_calories' => 400,
            ],
            [
                'title'          => 'وجبة الغداء البروتينية',
                'description'    => 'وجبة غداء غنية بالبروتين',
                'categories'     => 'غداء',
                'total_calories' => 600,
            ],
            [
                'title'          => 'وجبة العشاء الخفيفة',
                'description'    => 'وجبة عشاء خفيفة وصحية',
                'categories'     => 'عشاء',
                'total_calories' => 300,
            ],
            [
                'title'          => 'سناك ما قبل التمرين',
                'description'    => 'وجبة خفيفة قبل التمرين',
                'categories'     => 'سناك',
                'total_calories' => 200,
            ],
            [
                'title'          => 'سناك ما بعد التمرين',
                'description'    => 'وجبة بروتينية بعد التمرين',
                'categories'     => 'سناك',
                'total_calories' => 250,
            ],
        ];

        foreach ($meals as $meal) {
            Meal::create($meal);
        }
    }
}
