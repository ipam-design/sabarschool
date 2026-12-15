<?php

namespace Tests\Feature;

use App\Models\PpdbRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PpdbPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_pmb_hero_card_linking_to_ppdb(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PMB 2026/2027')
            ->assertSee('Daftar PMB 2026/2027')
            ->assertSee('Daftar Sekarang')
            ->assertSee('/ppdb?jenjang=tk')
            ->assertSee('/ppdb?jenjang=sd')
            ->assertSee('/ppdb?jenjang=sm');
    }

    public function test_ppdb_portal_and_register_pages_render(): void
    {
        $this->get('/ppdb?jenjang=sd')
            ->assertOk()
            ->assertSee('Penerimaan Murid Baru (PPDB) SABar')
            ->assertSee('Sekolah Dasar Alam');

        $this->get('/ppdb/daftar?jenjang=tk')
            ->assertOk()
            ->assertSee('Formulir Pendaftaran Online PPDB');
    }

    public function test_ppdb_registration_can_be_submitted_and_tracked_by_code(): void
    {
        $response = $this->post('/ppdb/daftar', [
            'jenjang' => 'sd',
            'student_name' => 'Alya Putri',
            'birth_date' => '2019-05-10',
            'gender' => 'P',
            'previous_school' => 'TK Alam Baturraden',
            'parent_name' => 'Budi Santoso',
            'parent_phone' => '081234567890',
            'parent_email' => 'budi@example.com',
            'address' => 'Jl. Raya Baturraden No. 12',
            'visit_date' => now()->addDays(5)->toDateString(),
            'notes' => 'Ingin melihat kelas SD.',
        ]);

        $registration = PpdbRegistration::query()->firstOrFail();
        $this->assertStringStartsWith('PPDB-2026-', $registration->registration_code);

        $response->assertRedirect(route('ppdb.status', ['code' => $registration->registration_code]));

        $this->get('/ppdb/status?code=' . $registration->registration_code)
            ->assertOk()
            ->assertSee('Alya Putri')
            ->assertSee('Langkah 4 dari 4')
            ->assertSee('Sedang diperiksa sekolah')
            ->assertSee('Ubah data atau dokumen')
            ->assertSee('Tanya sekolah')
            ->assertSee($registration->registration_code);
    }

    public function test_ppdb_status_handles_unknown_code(): void
    {
        $this->get('/ppdb/status?code=PPDB-2026-NONE')
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }
}
