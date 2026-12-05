<?php

namespace Tests\Feature;

use Tests\TestCase;

class RequirementsPageTest extends TestCase
{
    public function test_registration_requirements_page_renders_approved_content(): void
    {
        $this->get(route('requirements'))
            ->assertOk()
            ->assertSee('PERSYARATAN')
            ->assertSee('Berikut adalah persyaratan pendaftaran')
            ->assertSee('Berusia minimal 6 tahun')
            ->assertSee('Mengikuti rangkaian observasi / wawancara')
            ->assertSee('assets/requirements/admission-cartoon-temporary.png');
    }
}
