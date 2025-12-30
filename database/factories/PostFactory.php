<?php
namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(rand(3, 8));
        $content = $this->generateContent();
        
        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => $content,
            'excerpt' => $this->generateExcerpt($content),
            'featured_image' => $this->faker->randomElement([
                'https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                null, // Kadang-kadang tanpa gambar
            ]),
            'is_published' => $this->faker->boolean(80), // 80% published
            'published_at' => function (array $attributes) {
                return $attributes['is_published'] 
                    ? $this->faker->dateTimeBetween('-1 year', 'now')
                    : null;
            },
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }

    /**
     * State untuk post yang dipublikasikan
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * State untuk post draft
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    /**
     * State untuk post dengan gambar featured
     */
    public function withFeaturedImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured_image' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        ]);
    }

    /**
     * State untuk post tanpa gambar featured
     */
    public function withoutFeaturedImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured_image' => null,
        ]);
    }

    /**
     * Generate konten artikel yang lebih realistis
     */
    private function generateContent(): string
    {
        $paragraphs = [];
        $paragraphCount = rand(5, 15);
        
        for ($i = 0; $i < $paragraphCount; $i++) {
            $paragraphs[] = '<p>' . $this->faker->paragraph(rand(3, 8)) . '</p>';
            
            // Kadang tambahkan heading
            if ($i > 0 && $i % 3 === 0) {
                $headingLevel = rand(2, 3);
                $paragraphs[] = "<h{$headingLevel}>" . $this->faker->sentence(rand(4, 8)) . "</h{$headingLevel}>";
            }
            
            // Kadang tambahkan gambar inline
            if ($i > 0 && $i % 4 === 0 && $this->faker->boolean(30)) {
                $paragraphs[] = '<img src="' . $this->faker->imageUrl(800, 400) . '" alt="' . $this->faker->sentence(3) . '" class="img-fluid">';
            }
            
            // Kadang tambahkan blockquote
            if ($i > 0 && $i % 5 === 0 && $this->faker->boolean(20)) {
                $paragraphs[] = '<blockquote>' . $this->faker->paragraph(rand(1, 3)) . '</blockquote>';
            }
        }
        
        return implode("\n\n", $paragraphs);
    }

    /**
     * Generate excerpt dari konten
     */
    private function generateExcerpt(string $content): string
    {
        // Hapus tag HTML dan ambil 150 karakter pertama
        $plainText = strip_tags($content);
        $excerpt = substr($plainText, 0, 150);
        
        // Pastikan tidak memotong di tengah kata
        if (strlen($plainText) > 150) {
            $excerpt = substr($excerpt, 0, strrpos($excerpt, ' '));
        }
        
        return $excerpt . '...';
    }
}