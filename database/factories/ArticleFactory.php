<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    $title = fake()->sentence(4);

    return [
        'title' => $title,
        'slug' => \Illuminate\Support\Str::slug($title),
        'content' => fake()->paragraphs(3, true),
        'status' => fake()->randomElement(['draft', 'published']),
    ];
}
}
