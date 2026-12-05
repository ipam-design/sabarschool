<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use Illuminate\Database\Seeder;
use RuntimeException;

class NewsArticleSeeder extends Seeder
{
    public function run(): void
    {
        $content = json_decode(file_get_contents(__DIR__.'/news-content.json'), true, 512, JSON_THROW_ON_ERROR);

        foreach ([$content['featured'], ...$content['articles']] as $item) {
            if (! is_file(public_path($item['image']))) {
                throw new RuntimeException('Missing article image: '.$item['image']);
            }

            NewsArticle::query()->updateOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'category' => $item['category'] ?? null,
                'image_path' => $item['image'],
                'image_alt' => $item['alt'],
                'is_featured' => $item['slug'] === $content['featured']['slug'],
                'published_at' => $item['date'],
            ]);
        }
    }
}
