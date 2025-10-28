<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Sport', 'color' => '#EF4444'],           // Rouge
            ['name' => 'Développement', 'color' => '#3B82F6'],   // Bleu
            ['name' => 'News', 'color' => '#8B5CF6'],            // Violet
            ['name' => 'Nourriture', 'color' => '#F59E0B'],      // Orange
            ['name' => 'Nature', 'color' => '#10B981'],          // Vert
            ['name' => 'Voyage', 'color' => '#06B6D4'],          // Cyan
            ['name' => 'Géographie', 'color' => '#14B8A6'],      // Teal
            ['name' => 'Gaming', 'color' => '#EC4899'],          // Pink
            ['name' => 'Culture', 'color' => '#6366F1'],         // Indigo
            ['name' => 'Économie', 'color' => '#84CC16'],        // Lime
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'color' => $category['color'],
            ]);
        }
    }
}
