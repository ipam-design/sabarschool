<?php

namespace Tests\Feature;

use App\Services\ScrapeArticleRepository;
use Tests\TestCase;

class ArticlePageTest extends TestCase
{
    public function test_repository_parses_all_scrape_markdown_articles(): void
    {
        $repo = app(ScrapeArticleRepository::class);
        $articles = $repo->all();

        $this->assertCount(81, $articles);
        foreach ($articles as $article) {
            $this->assertNotEmpty($article['path']);
            $this->assertNotEmpty($article['headline']);
            $this->assertNotEmpty($article['type']);
            $this->assertNotEmpty($article['html']);
        }
    }

    public function test_article_archive_lists_articles_and_supports_filtering(): void
    {
        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Artikel &amp; Panduan SABar', false)
            ->assertSee('Menampilkan 81 artikel');

        $this->get('/artikel?type=Kurikulum')
            ->assertOk()
            ->assertSee('Menampilkan 10 artikel');

        $this->get('/artikel?q=berkebun')
            ->assertOk()
            ->assertSee('Berkebun');
    }

    public function test_nested_and_single_segment_article_pages_render_correctly(): void
    {
        $this->get('/cara-belajar/belajar-dengan-tangan')
            ->assertOk()
            ->assertSee('Belajar lewat Pengalaman: Tangan, Tubuh, dan Rasa Ingin Tahu')
            ->assertSee('cara-belajar')
            ->assertSee('Artikel Terkait')
            ->assertSee('<h2>Tangan Sibuk, Pikiran Bekerja</h2>', false);

        $this->get('/spmb/biaya')
            ->assertOk()
            ->assertSee('Wali murid &amp; PPDB', false);

        $this->get('/spmb/kunjungan')
            ->assertRedirect('/kontak');

        $this->get('/english-club-project')
            ->assertOk();
    }

    public function test_article_renders_featured_and_inline_google_drive_images(): void
    {
        $this->get('/cara-belajar/berkebun')
            ->assertOk()
            ->assertSee('wp-featured-image')
            ->assertSee('/assets/drive/1RQcAnv6LqPkZdJVqZTtJMHyb63pGE5_O.jpg', false)
            ->assertSee('/assets/drive/1lCYtqbD58QlC0nP7FXsc3zrWTUjEQiwa.jpg', false);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('wp-card-thumb');
    }

    public function test_unknown_article_path_returns_404(): void
    {
        $this->get('/halaman-yang-tidak-ada-sama-sekali')
            ->assertNotFound();
    }
}
