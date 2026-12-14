<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_renders_preview_and_temporary_illustration(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('HUBUNGI KAMI')
            ->assertSee('KIRIM PESAN')
            ->assertSee('INFORMASI KONTAK')
            ->assertSee('assets/drive/1I-omZtnX3sXyVqMNyS3VzlsEY1K1qDeu.jpg')
            ->assertSee('pengiriman pesan belum tersedia')
            ->assertSee('disabled');
    }
}
