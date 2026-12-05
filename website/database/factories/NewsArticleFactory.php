<?php

namespace Database\Factories;

use App\Models\NewsArticle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<NewsArticle> */
class NewsArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'title' => $title,
            'excerpt' => fake()->sentence(12),
            'image_path' => 'assets/news/article-01.jpg',
            'image_alt' => $title,
            'published_at' => now()->subDay(),
        ];
    }
}
