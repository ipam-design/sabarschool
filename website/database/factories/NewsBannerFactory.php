<?php

namespace Database\Factories;

use App\Models\NewsBanner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<NewsBanner> */
class NewsBannerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'placement' => 'test-'.Str::lower(Str::random(8)),
            'image_path' => 'assets/news/sidebar-upper.jpg',
            'image_alt' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
