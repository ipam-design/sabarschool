<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use League\CommonMark\GithubFlavoredMarkdownConverter;
use Symfony\Component\Yaml\Yaml;

class ScrapeArticleRepository
{
    private ?Collection $articles = null;

    private GithubFlavoredMarkdownConverter $markdown;

    public function __construct(
        private readonly ?string $directory = null,
    ) {
        $this->markdown = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Return all parsed articles sorted by category and title.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        if ($this->articles !== null) {
            return $this->articles;
        }

        $dir = $this->directory ?? base_path('../scrape');
        $files = glob($dir . '/*.md') ?: [];
        sort($files);

        $items = [];
        foreach ($files as $file) {
            $parsed = $this->parseFile($file);
            if ($parsed !== null) {
                $items[] = $parsed;
            }
        }

        return $this->articles = collect($items);
    }

    /**
     * Find a single article by its URL path (e.g. "cara-belajar/belajar-dengan-tangan").
     */
    public function findByPath(string $path): ?array
    {
        $normalized = trim($path, '/');

        return $this->all()->firstWhere('path', $normalized);
    }

    /**
     * Return category names with article counts.
     *
     * @return Collection<string, int>
     */
    public function categories(): Collection
    {
        return $this->all()
            ->groupBy('type')
            ->map(fn (Collection $group) => $group->count())
            ->sortKeys();
    }

    /**
     * Return up to $limit related articles in the same category, excluding $currentPath.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function related(array $article, int $limit = 5): Collection
    {
        return $this->all()
            ->filter(fn (array $item) => $item['type'] === $article['type'] && $item['path'] !== $article['path'])
            ->take($limit)
            ->values();
    }

    /**
     * Return previous and next articles within the sorted collection.
     *
     * @return array{prev: ?array<string, mixed>, next: ?array<string, mixed>}
     */
    public function neighbors(array $article): array
    {
        $all = $this->all()->values();
        $index = $all->search(fn (array $item) => $item['path'] === $article['path']);

        if ($index === false) {
            return ['prev' => null, 'next' => null];
        }

        return [
            'prev' => $index > 0 ? $all->get($index - 1) : null,
            'next' => $index < $all->count() - 1 ? $all->get($index + 1) : null,
        ];
    }

    private function parseFile(string $filePath): ?array
    {
        $raw = file_get_contents($filePath);
        if ($raw === false) {
            return null;
        }

        if (! preg_match('/\A---\r?\n(.*?)\r?\n---\r?\n(.*)$/s', $raw, $matches)) {
            return null;
        }

        $meta = Yaml::parse($matches[1]);
        if (! is_array($meta)) {
            return null;
        }

        $body = ltrim($matches[2]);
        $headline = (string) ($meta['title'] ?? pathinfo($filePath, PATHINFO_FILENAME));

        // Strip leading H1 so the Blade template renders a single semantic <h1>.
        if (preg_match('/\A#\s+([^\r\n]+)\r?\n+(.*)$/s', $body, $headingMatch)) {
            $headline = trim($headingMatch[1]);
            $body = ltrim($headingMatch[2]);
        }

        $sourceUrl = (string) ($meta['source_url'] ?? '');
        $parsedPath = parse_url($sourceUrl, PHP_URL_PATH) ?: '';
        $path = trim($parsedPath, '/');
        if ($path === '') {
            $path = pathinfo($filePath, PATHINFO_FILENAME);
        }

        $wordCount = str_word_count(strip_tags($body));
        $readingMinutes = max(1, (int) ceil($wordCount / 200));

        $body = $this->normalizeMarkdownImages($body);
        $image = $this->normalizeImageUrl((string) ($meta['image'] ?? ''));
        $imageAlt = trim((string) ($meta['image_alt'] ?? $headline));

        return [
            'slug' => pathinfo($filePath, PATHINFO_FILENAME),
            'path' => $path,
            'url' => '/' . $path,
            'title' => (string) ($meta['title'] ?? $headline),
            'headline' => $headline,
            'type' => (string) ($meta['type'] ?? 'Artikel'),
            'status' => (string) ($meta['status'] ?? ''),
            'rewritten' => (string) ($meta['rewritten'] ?? ''),
            'source_url' => $sourceUrl,
            'image' => $image !== '' ? $image : null,
            'image_alt' => $imageAlt,
            'excerpt' => $this->extractExcerpt($body),
            'reading_minutes' => $readingMinutes,
            'html' => $this->markdown->convert($body)->getContent(),
        ];
    }

    private function normalizeMarkdownImages(string $markdown): string
    {
        return preg_replace_callback(
            '/!\[([^\]]*)\]\(([^)\s]+)\)/',
            fn (array $m) => '![' . $m[1] . '](' . $this->normalizeImageUrl($m[2]) . ')',
            $markdown
        ) ?? $markdown;
    }

    private function normalizeImageUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $driveId = null;
        if (preg_match('~^https?://drive\.google\.com/file/d/([A-Za-z0-9_-]+)~', $url, $m)) {
            $driveId = $m[1];
        } elseif (preg_match('~^https?://drive\.google\.com/(?:open|uc|thumbnail)\?(?:[^#]*&)?id=([A-Za-z0-9_-]+)~', $url, $m)) {
            $driveId = $m[1];
        } elseif (preg_match('~^https?://lh3\.googleusercontent\.com/d/([A-Za-z0-9_-]+)~', $url, $m)) {
            $driveId = $m[1];
        }

        if ($driveId !== null) {
            $localRelative = 'assets/drive/' . $driveId . '.jpg';
            if (is_file(public_path($localRelative))) {
                return '/' . $localRelative;
            }

            return 'https://lh3.googleusercontent.com/d/' . $driveId . '=w1200';
        }

        return $url;
    }

    private function extractExcerpt(string $markdownBody): string
    {
        $lines = preg_split('/\r?\n\r?\n/', trim($markdownBody)) ?: [];

        foreach ($lines as $block) {
            $trimmed = trim($block);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || str_starts_with($trimmed, '|') || str_starts_with($trimmed, '>') || str_starts_with($trimmed, '![')) {
                continue;
            }
            // Skip standalone CTA link blocks like "[Jadwalkan Kunjungan](/spmb/kunjungan)"
            if (preg_match('/\A\[[^\]]+\]\([^)]+\)\z/', $trimmed)) {
                continue;
            }

            $plain = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $trimmed) ?? $trimmed;
            $plain = str_replace(['**', '*', '`'], '', $plain);
            $plain = preg_replace('/\s+/', ' ', trim($plain)) ?? '';

            if ($plain !== '') {
                return Str::limit($plain, 175);
            }
        }

        return '';
    }
}
