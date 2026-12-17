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
        $type = (string) ($meta['type'] ?? 'Artikel');

        return [
            'slug' => pathinfo($filePath, PATHINFO_FILENAME),
            'path' => $path,
            'url' => '/' . $path,
            'title' => (string) ($meta['title'] ?? $headline),
            'headline' => $headline,
            'type' => $type,
            'status' => (string) ($meta['status'] ?? ''),
            'rewritten' => (string) ($meta['rewritten'] ?? ''),
            'source_url' => $sourceUrl,
            'image' => $image !== '' ? $image : null,
            'thumbnail' => $image !== '' ? $image : $this->fallbackThumbnail($type, $path),
            'image_alt' => $imageAlt,
            'excerpt' => $this->extractExcerpt($body),
            'reading_minutes' => $readingMinutes,
            'html' => $this->markdown->convert($body)->getContent(),
        ];
    }

    private function fallbackThumbnail(string $type, string $path): string
    {
        $pool = match (strtolower($type)) {
            'cara-belajar' => [
                '/assets/drive/1RQcAnv6LqPkZdJVqZTtJMHyb63pGE5_O.jpg',
                '/assets/drive/1I-omZtnX3sXyVqMNyS3VzlsEY1K1qDeu.jpg',
                '/assets/drive/19kOKvmDONLK6o0ePYOTD7xyonCthW-Cv.jpg',
            ],
            'kurikulum' => [
                '/assets/drive/1WQSdsEfuJGKLJ7ZXNU_it53NLSYQxadl.jpg',
                '/assets/drive/1-aDXnSUMdQojosTmN0PN2kfMUfkCqKJT.jpg',
                '/assets/drive/1e1Z7ZsSb00vZ4J1CQFxbi_ahs76Fqtak.jpg',
            ],
            'unit & jenjang' => [
                '/assets/drive/1M8YKaswz2msbn7Onl_5RkJ6jYF1vzUFl.jpg',
                '/assets/drive/1repEfl8L90Fg6RTj2j59Ri_BfcjZi7q4.jpg',
            ],
            'wali murid & ppdb' => [
                '/assets/news/article-06.jpg',
                '/assets/news/article-10.jpg',
            ],
            'mengenal' => [
                '/assets/drive/1aVbKIOH-q1QYcz40sW0-mqbZkpIP4DQl.jpg',
                '/assets/news/featured.jpg',
            ],
            default => [
                '/assets/news/article-01.jpg',
                '/assets/news/article-02.jpg',
                '/assets/news/article-04.jpg',
                '/assets/news/article-07.jpg',
            ],
        };

        return $pool[abs(crc32($path)) % count($pool)];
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
