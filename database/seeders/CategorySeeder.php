<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Interactive Multimedia', 'Software Engineering'];
        foreach ($categories as $cat)
            Category::create([
                'name' => $cat,
                'slug' => str::slug($cat)
            ]);

    }
}
