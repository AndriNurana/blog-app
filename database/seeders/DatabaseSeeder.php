<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
 $this->call([
            // Seeder lainnya
            UserSeeder::class,
            CategorySeeder::class,
            // Post seeder harus dijalankan setelah user dan category
            PostSeeder::class,
        ]);


    }
}
