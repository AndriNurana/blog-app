<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Data statis
        $staticCategories = [
            [
                'name' => 'Teknologi',
                'slug' => 'teknologi',
                'description' => 'Berita dan artikel tentang perkembangan teknologi terkini',
            ],
            [
                'name' => 'Bisnis',
                'slug' => 'bisnis',
                'description' => 'Informasi seputar bisnis, ekonomi, dan finansial',
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Berita olahraga dari dalam dan luar negeri',
            ],
        ];
        
        foreach ($staticCategories as $category) {
            Category::create($category);
        }
        
        // Atau menggunakan factory
        Category::factory()->count(7)->create();
    }
}