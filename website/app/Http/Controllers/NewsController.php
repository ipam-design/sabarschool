<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\NewsBanner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $published = NewsArticle::query()->where('published_at', '<=', now());
        $featured = (clone $published)->where('is_featured', true)->orderByDesc('published_at')->first();
        $articles = (clone $published)
            ->when($featured, fn ($query) => $query->whereKeyNot($featured->getKey()))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        $recentPosts = (clone $published)->orderByDesc('published_at')->limit(5)->get();
        $banners = NewsBanner::query()->where('is_active', true)->get()->keyBy('placement');

        return view('pages.news', compact('featured', 'articles', 'recentPosts', 'banners'));
    }

    public function show(NewsArticle $article): View
    {
        abort_unless($article->published_at && $article->published_at->lte(now()), 404);

        return view('pages.news-show', compact('article'));
    }
}
