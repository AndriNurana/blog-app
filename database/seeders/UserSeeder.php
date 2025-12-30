<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data statis untuk user penting
        $importantUsers = [
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'remember_token' => Str::random(10),
                'created_at' => now()->subYears(2),
                'updated_at' => now(),
            ],
            [
                'name' => 'Editor Utama',
                'email' => 'editor@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('editor123'),
                'remember_token' => Str::random(10),
                'created_at' => now()->subYear(1),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penulis',
                'email' => 'author@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('author123'),
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(6),
                'updated_at' => now(),
            ],
            [
                'name' => 'User Biasa',
                'email' => 'user@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('user123'),
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(3),
                'updated_at' => now(),
            ],
        ];

        foreach ($importantUsers as $userData) {
            User::create($userData);
        }


        // Membuat user tambahan dengan factory
        User::factory()->count(10)->create();

        // Membuat user dengan email belum terverifikasi
        User::factory()->count(3)->unverified()->create();

        // Membuat user dengan nama Indonesia
        $indonesianNames = [
            'Budi Santoso',
            'Sari Wijaya',
            'Agus Setiawan',
            'Dewi Lestari',
            'Hendra Pratama',
            'Maya Sari',
            'Rudi Hartono',
            'Lina Anggraeni',
            'Fajar Nugroho',
            'Rina Permata',
        ];

        foreach ($indonesianNames as $name) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';
            User::factory()->create([
                'name' => $name,
                'email' => $email,
            ]);
        }

        // Membuat user dengan tanggal dibuat yang berbeda-beda (untuk simulasi user lama)
        $faker = \Faker\Factory::create('id_ID');
        $oldUsers = [];
        
        for ($i = 0; $i < 5; $i++) {
            $oldUsers[] = [
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'email_verified_at' => $faker->dateTimeBetween('-2 years', '-1 year'),
                'password' => Hash::make('password123'),
                'remember_token' => Str::random(10),
                'created_at' => $faker->dateTimeBetween('-2 years', '-1 year'),
                'updated_at' => $faker->dateTimeBetween('-1 year', 'now'),
            ];
        }

        User::insert($oldUsers);

        // Output informasi
        $this->command->info('User seeding completed!');
        $this->command->info('Total users: ' . User::count());
        $this->command->info('Email verified users: ' . User::whereNotNull('email_verified_at')->count());
        $this->command->info('Unverified users: ' . User::whereNull('email_verified_at')->count());
        
        // Tampilkan user penting untuk testing
        $this->command->info("\n=== User Penting untuk Login ===");
        $this->command->info("Admin: admin@example.com / admin123");
        $this->command->info("Editor: editor@example.com / editor123");
        $this->command->info("Author: author@example.com / author123");
        $this->command->info("User: user@example.com / user123");
    }
}