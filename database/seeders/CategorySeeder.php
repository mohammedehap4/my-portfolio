<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $categories = [
        ['name_ar' => 'تصميم للطباعة والنشر', 'name_en' => 'Print Design'],
        ['name_ar' => 'تصميم الهوية البصرية', 'name_en' => 'Visual Identity'],
        ['name_ar' => 'تصميم سوشيال ميديا', 'name_en' => 'Social Media Design'],
        ['name_ar' => 'UI/UX Design', 'name_en' => 'UI/UX Design'],
    ];

    foreach ($categories as $cat) {
        // نستخدم updateOrCreate عشان لو موجودين يعدلهم ولو مش موجودين يضيفهم
        \App\Models\Category::updateOrCreate(
            ['name_ar' => $cat['name_ar']], 
            ['name_en' => $cat['name_en']]
        );
    }
    }
}
