<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Websites, web applications, and full-stack solutions.',
            ],
            [
                'name' => 'Mobile App Development',
                'slug' => 'mobile-app-development',
                'description' => 'Android, iOS, and cross-platform mobile applications.',
            ],
            [
                'name' => 'Desktop Software',
                'slug' => 'desktop-software',
                'description' => 'Desktop applications and productivity software.',
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'description' => 'Interface design, user experience, prototyping, and design systems.',
            ],
            [
                'name' => 'Backend & APIs',
                'slug' => 'backend-apis',
                'description' => 'Server-side development, REST APIs, and system integrations.',
            ],
            [
                'name' => 'Database Engineering',
                'slug' => 'database-engineering',
                'description' => 'Database design, optimization, reporting, and data management.',
            ],
            [
                'name' => 'Cybersecurity',
                'slug' => 'cybersecurity',
                'description' => 'Security analysis, protection, auditing, and vulnerability assessment.',
            ],
            [
                'name' => 'Artificial Intelligence & Data Science',
                'slug' => 'artificial-intelligence-data-science',
                'description' => 'Machine learning, data analysis, and intelligent software solutions.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
