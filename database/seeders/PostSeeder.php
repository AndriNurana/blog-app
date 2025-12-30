<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user dan category terlebih dahulu
        if (User::count() === 0) {
            User::factory()->count(3)->create();
        }
        
        if (Category::count() === 0) {
            Category::factory()->count(5)->create();
        }

        // Contoh 1: Menggunakan Factory untuk membuat banyak post
        Post::factory()->count(30)->create();

        // Contoh 2: Membuat post khusus untuk user tertentu
        $adminUser = User::where('email', 'admin@example.com')->first();
        if ($adminUser) {
            Post::factory()->count(5)->create([
                'user_id' => $adminUser->id,
                'is_published' => true,
            ]);
        }

        // Contoh 3: Membuat post dengan data statis (featured posts)
        $featuredPosts = [
            [
                'title' => 'Getting Started dengan Laravel 10',
                'slug' => 'getting-started-dengan-laravel-10',
                'content' => $this->generateLaravelContent(),
                'excerpt' => 'Panduan lengkap untuk memulai pengembangan web dengan Laravel 10...',
                'featured_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'user_id' => User::inRandomOrder()->first()->id,
                'category_id' => Category::where('slug', 'teknologi')->first()->id,
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Tips Mengoptimalkan Performa Website',
                'slug' => 'tips-mengoptimalkan-performa-website',
                'content' => $this->generatePerformanceContent(),
                'excerpt' => '10 tips praktis untuk meningkatkan kecepatan dan performa website Anda...',
                'featured_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'user_id' => User::inRandomOrder()->first()->id,
                'category_id' => Category::where('slug', 'teknologi')->first()->id,
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(2),
            ],
        ];

        foreach ($featuredPosts as $post) {
            Post::create($post);
        }

        // Contoh 4: Membuat post untuk kategori tertentu
        $technologyCategory = Category::where('slug', 'teknologi')->first();
        if ($technologyCategory) {
            Post::factory()->count(8)->create([
                'category_id' => $technologyCategory->id,
                'is_published' => true,
            ]);
        }

        // Contoh 5: Membuat post draft
        Post::factory()->count(3)->draft()->create();
        
        // Contoh 6: Membuat post dengan gambar featured
        Post::factory()->count(5)->withFeaturedImage()->create();
        
        // Output informasi
        $this->command->info('Post seeding completed!');
        $this->command->info('Total posts: ' . Post::count());
        $this->command->info('Published posts: ' . Post::where('is_published', true)->count());
        $this->command->info('Draft posts: ' . Post::where('is_published', false)->count());
    }

    /**
     * Generate konten untuk artikel Laravel
     */
    private function generateLaravelContent(): string
    {
        return <<<HTML
<h2>Apa itu Laravel?</h2>
<p>Laravel adalah framework PHP yang elegan dan ekspresif dengan sintaks yang bersih. Framework ini dirancang untuk memudahkan pengembangan aplikasi web dengan fitur-fitur seperti routing, authentication, sessions, caching, dan lainnya.</p>

<h2>Instalasi Laravel</h2>
<p>Untuk memulai dengan Laravel, Anda dapat menginstalnya menggunakan Composer:</p>

<pre><code>composer create-project laravel/laravel nama-projek</code></pre>

<h2>Struktur Direktori</h2>
<p>Laravel memiliki struktur direktori yang terorganisir dengan baik:</p>
<ul>
    <li><strong>app/</strong> - Berisi logika aplikasi</li>
    <li><strong>database/</strong> - Migrations, seeders, dan factories</li>
    <li><strong>resources/</strong> - Views dan assets</li>
    <li><strong>routes/</strong> - Definisi route aplikasi</li>
</ul>

<blockquote>Laravel membuat pengembangan web menjadi menyenangkan dan kreatif!</blockquote>
HTML;
    }

    /**
     * Generate konten untuk artikel optimasi performa
     */
    private function generatePerformanceContent(): string
    {
        return <<<HTML
<h2>Mengapa Performa Website Penting?</h2>
<p>Website yang lambat dapat meningkatkan bounce rate dan mengurangi konversi. Menurut penelitian, 40% pengguna akan meninggalkan website yang membutuhkan waktu lebih dari 3 detik untuk loading.</p>

<img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Website Performance Metrics" class="img-fluid">

<h2>Tips Optimasi</h2>
<ol>
    <li><strong>Optimasi Gambar:</strong> Kompres gambar sebelum upload</li>
    <li><strong>Gunakan Cache:</strong> Implementasi caching untuk konten statis</li>
    <li><strong>Minify CSS & JS:</strong> Kurangi ukuran file dengan minification</li>
    <li><strong>CDN:</strong> Gunakan Content Delivery Network</li>
    <li><strong>Lazy Loading:</strong> Implementasi lazy loading untuk gambar</li>
</ol>

<p>Dengan menerapkan tips-tips di atas, Anda dapat meningkatkan performa website secara signifikan.</p>
HTML;
    }
}