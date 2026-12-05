<?php

namespace Database\Seeders;

use App\Models\NewsBanner;
use Illuminate\Database\Seeder;
use RuntimeException;

class NewsBannerSeeder extends Seeder
{
    public function run(): void
    {
        $content = json_decode(file_get_contents(__DIR__.'/news-content.json'), true, 512, JSON_THROW_ON_ERROR);

        foreach ($content['sidebar'] as $index => $item) {
            if (! is_file(public_path($item['image']))) {
                throw new RuntimeException('Missing banner image: '.$item['image']);
            }

            NewsBanner::query()->updateOrCreate(['placement' => $index === 0 ? 'upper' : 'lower'], [
                'title' => $item['purpose'],
                'image_path' => $item['image'],
                'image_alt' => $item['alt'],
                'link_url' => $item['link'],
                'is_active' => true,
            ]);
        }
    }
}
