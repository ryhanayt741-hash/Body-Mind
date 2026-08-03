<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
         DB::statement('SET FOREIGN_KEY_CHECKS=0;');
         Wallet::truncate();
         User::truncate();
         DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $admin = User::create([
            'first_name' => 'مدير',
            'last_name'  => 'النظام',
            'email'      => 'admin@bodymind.com',
            'password'   => Hash::make('password123'),
            'phone'      => '0991111111',
            'gender'     => 'male',
            'dob'        => '1990-01-01',
            'type'       => 'admin',
        ]);

        Wallet::create([
            'user_id'     => $admin->id,
            'balance'     => 0,
            'currency'    => 'USD',
            'last_update' => now(),
        ]);


        $coaches = [
            ['first_name' => 'أحمد',   'last_name' => 'الخالد',  'email' => 'coach1@bodymind.com'],
            ['first_name' => 'محمد',   'last_name' => 'السالم',  'email' => 'coach2@bodymind.com'],
            ['first_name' => 'خالد',   'last_name' => 'العمري',  'email' => 'coach3@bodymind.com'],
            ['first_name' => 'سارة',   'last_name' => 'الأحمد',  'email' => 'coach4@bodymind.com'],
            ['first_name' => 'نورة',   'last_name' => 'المطيري', 'email' => 'coach5@bodymind.com'],
        ];

        foreach ($coaches as $coach) {
            $user = User::create([
                'first_name' => $coach['first_name'],
                'last_name'  => $coach['last_name'],
                'email'      => $coach['email'],
                'password'   => Hash::make('password123'),
                'phone'      => '099' . rand(1000000, 9999999),
                'gender'     => 'male',
                'dob'        => '1990-01-01',
                'type'       => 'coach',
            ]);

            Wallet::create([
                'user_id'     => $user->id,
                'balance'     => rand(100, 500),
                'currency'    => 'USD',
                'last_update' => now(),
            ]);
        }

        $players = [
            ['first_name' => 'علي',    'last_name' => 'الزهراني', 'email' => 'player1@bodymind.com'],
            ['first_name' => 'عمر',    'last_name' => 'الغامدي',  'email' => 'player2@bodymind.com'],
            ['first_name' => 'يوسف',   'last_name' => 'القحطاني', 'email' => 'player3@bodymind.com'],
            ['first_name' => 'فاطمة',  'last_name' => 'العتيبي',  'email' => 'player4@bodymind.com'],
            ['first_name' => 'مريم',   'last_name' => 'الدوسري',  'email' => 'player5@bodymind.com'],
            ['first_name' => 'ريم',    'last_name' => 'الشمري',   'email' => 'player6@bodymind.com'],
            ['first_name' => 'لارا',    'last_name' => 'الحربي',   'email' => 'player7@bodymind.com'],
            ['first_name' => 'دانا',   'last_name' => 'المالكي',  'email' => 'player8@bodymind.com'],
            ['first_name' => 'سلمى',   'last_name' => 'الرشيدي',  'email' => 'player9@bodymind.com'],
            ['first_name' => 'هنوف',   'last_name' => 'العنزي',   'email' => 'player10@bodymind.com'],
        ];

        foreach ($players as $player) {
            $user = User::create([
                'first_name' => $player['first_name'],
                'last_name'  => $player['last_name'],
                'email'      => $player['email'],
                'password'   => Hash::make('password123'),
                'phone'      => '099' . rand(1000000, 9999999),
                'gender'     => 'female',
                'dob'        => '2000-01-01',
                'type'       => 'player',
            ]);

            Wallet::create([
                'user_id'     => $user->id,
                'balance'     => rand(50, 300),
                'currency'    => 'USD',
                'last_update' => now(),
            ]);
        }
    }
}
