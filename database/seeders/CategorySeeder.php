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
                'name' => 'Software Engineering',
                'slug' => 'software-engineering',
                'description' => 'Architecture notes, testing habits, and lessons from real coursework builds.',
            ],
            [
                'name' => 'Web Systems',
                'slug' => 'web-systems',
                'description' => 'Laravel, REST API design, authentication flows, and database modeling.',
            ],
            [
                'name' => 'Mobile Dev',
                'slug' => 'mobile-dev',
                'description' => 'Flutter layouts, local storage, and shipping Android APKs that behave offline.',
            ],
            [
                'name' => 'Study Notes',
                'slug' => 'study-notes',
                'description' => 'Compact summaries for algorithms, operating systems, and exam prep.',
            ],
            [
                'name' => 'Campus Life',
                'slug' => 'campus-life',
                'description' => 'Stories, study spots, and late-night lab sessions around TAU.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
