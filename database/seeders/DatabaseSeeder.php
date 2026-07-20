<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void
{
    $user = User::factory()->create([
        'name' => 'Demo User',
        'email' => 'demo@example.com',
        'password' => bcrypt('password'),
    ]);

    $categories = Category::factory(3)->create([
        'user_id' => $user->id,
    ]);

    $categories->each(function ($category) use ($user) {
        Article::factory(3)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    });
}
}
