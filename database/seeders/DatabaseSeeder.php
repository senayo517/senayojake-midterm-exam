<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\itemcategory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        foreach (['Jewelry', 'Electronics'] as $categoryName) {
            itemcategory::query()->firstOrCreate([
                'categorgy_name' => $categoryName,
            ]);
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
