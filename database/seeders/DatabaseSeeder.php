<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil semua seeder di dalam array
        $this->call([
            UserSeeder::class,
            CustomerSeeder::class,
            ProductSeeder::class,
        ]);

        // Buat 10 data dummy user tambahan
        \App\Models\User::factory(10)->create();

        // Contoh jika ingin buat 1 user manual
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
