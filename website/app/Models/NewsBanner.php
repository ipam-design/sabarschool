<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsBanner extends Model
{
    /** @use HasFactory<\Database\Factories\NewsBannerFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['placement', 'title', 'image_path', 'image_alt', 'link_url', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
