<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Soporte Técnico', 'color' => '#ef4444'],
            ['name' => 'Facturación',     'color' => '#f59e0b'],
            ['name' => 'Ventas',          'color' => '#10b981'],
            ['name' => 'General',         'color' => '#6366f1'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name'  => $category['name'],
                'slug'  => Str::slug($category['name']),
                'color' => $category['color'],
            ]);
        }
    }
}
