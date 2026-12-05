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
            ->assertSee('assets/contact/contact-cartoon-temporary.png')
            ->assertSee('pengiriman pesan belum tersedia')
            ->assertSee('disabled');
    }
}
