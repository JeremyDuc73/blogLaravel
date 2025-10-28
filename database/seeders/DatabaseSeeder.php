<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Ordre important : Users -> Categories -> Articles
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
