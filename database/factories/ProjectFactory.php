<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(2, true),
            'status' => 'published',
            'project_date' => fake()->date(),
            'project_url' => fake()->url(),
            'repository_url' => 'https://github.com/portfolio-kelompok/' . Str::slug($title),
            'thumbnail' => null,
            'is_featured' => false,
        ];
    }
}
