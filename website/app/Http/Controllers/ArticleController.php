<?php

namespace App\Http\Controllers;

use App\Services\ScrapeArticleRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ScrapeArticleRepository $articles,
    ) {}

    public function index(Request $request): View
    {
        $activeType = trim((string) $request->query('type', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        $filtered = $this->articles->all();

        if ($activeType !== '') {
            $filtered = $filtered->filter(
                fn (array $item) => strcasecmp($item['type'], $activeType) === 0
            );
        }

        if ($searchQuery !== '') {
            $needle = mb_strtolower($searchQuery);
            $filtered = $filtered->filter(function (array $item) use ($needle): bool {
                $haystack = mb_strtolower(
                    $item['title'] . ' ' . $item['headline'] . ' ' . $item['excerpt'] . ' ' . $item['type']
                );

                return str_contains($haystack, $needle);
            });
        }

        $filtered = $filtered->values();
        $perPage = 12;
        $currentPage = max(1, (int) $request->query('page', 1));
        $items = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $articles = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $categories = $this->articles->categories();
        $totalCount = $this->articles->all()->count();

        return view('pages.article-index', compact(
            'articles',
            'categories',
            'activeType',
            'searchQuery',
            'totalCount',
        ));
    }

    public function show(string $path): View
    {
        $article = $this->articles->findByPath($path);
        abort_if($article === null, 404);

        $related = $this->articles->related($article, 5);
        $categories = $this->articles->categories();
        $neighbors = $this->articles->neighbors($article);

        return view('pages.article-show', compact(
            'article',
            'related',
            'categories',
            'neighbors',
        ));
    }
}
