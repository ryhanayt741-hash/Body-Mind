<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\User;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('type', 'admin')->first();

        $announcements = [
            [
                'title'   => 'مرحباً بكم في Body & Mind',
                'content' => 'يسعدنا انضمامكم لمنصتنا الرياضية!',
                'status'  => 'active',
            ],
            [
                'title'   => 'عروض رمضان',
                'content' => 'احصل على خصم 20% على جميع الاشتراكات',
                'status'  => 'active',
            ],
            [
                'title'   => 'مدربين جدد',
                'content' => 'انضم مدربون جدد للمنصة، تعرف عليهم الآن!',
                'status'  => 'active',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create([
                'user_id' => $admin->id,
                'title'   => $announcement['title'],
                'content' => $announcement['content'],
                'status'  => $announcement['status'],
            ]);
        }
    }
}
