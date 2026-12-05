<?php

namespace Tests\Feature;

use App\Models\NewsArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_listing_summary_reflects_current_page_and_total(): void
    {
        NewsArticle::factory()->count(10)->create();

        $this->get('/news')
            ->assertOk()
            ->assertSee('Showing 1–9 of 10 stories');

        $this->get('/news?page=2')
            ->assertOk()
            ->assertSee('Showing 10–10 of 10 stories');
    }

    public function test_listing_summary_handles_an_empty_database(): void
    {
        $this->get('/news')
            ->assertOk()
            ->assertSee('Showing 0 of 0 stories');
    }
}
