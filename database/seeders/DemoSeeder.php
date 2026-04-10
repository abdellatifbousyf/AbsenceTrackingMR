<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ إنشاء قسم تجريبي
        $class = ClassModel::create([
            'name'  => 'الأولى إعدادي أ',
            'level' => 'إعدادي'
        ]);

        // 2️⃣ إنشاء المستخدمين الأساسيين
        User::create([
            'name' => 'المدير العام',
            'email' => 'admin@school.ma',
            'role' => 'director',
            'password' => Hash::make('12345678')
        ]);

        User::create([
            'name' => 'الحارس العام',
            'email' => 'guard@school.ma',
            'role' => 'guard',
            'password' => Hash::make('12345678')
        ]);

        User::create([
            'name' => 'أستاذ الرياضيات',
            'email' => 'teacher@school.ma',
            'role' => 'teacher',
            'password' => Hash::make('12345678')
        ]);

        // 3️⃣ إنشاء 5 تلاميذ تابعين للقسم
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name'     => "تلميذ رقم {$i}",
                'email'    => "student{$i}@school.ma",
                'role'     => 'student',
                'class_id' => $class->id,
                'password' => Hash::make('12345678'),
            ]);
        }
    }
}
