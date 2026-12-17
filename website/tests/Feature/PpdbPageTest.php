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

    public function test_guardian_can_register_account_login_and_register_student(): void
    {
        $this->get('/ppdb/akun/daftar')
            ->assertOk()
            ->assertSee('Buat Akun Wali Murid')
            ->assertSee('Langkah 1 dari 4');

        $registerResponse = $this->post('/ppdb/akun/daftar', [
            'nama_wali' => 'Siti Aminah',
            'no_hp' => '081200001111',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect(route('ppdb.index'));

        $this->get('/ppdb/akun')
            ->assertOk()
            ->assertSee('Halo, Siti Aminah')
            ->assertSee('PPDB26-0001');

        $this->get('/ppdb/daftar?jenjang=sd')
            ->assertOk()
            ->assertSee('Langkah 3 dari 4')
            ->assertSee('Siti Aminah')
            ->assertSee('081200001111');

        $this->post('/ppdb/daftar', [
            'jenjang' => 'sd',
            'student_name' => 'Zaki Pratama',
            'nik' => '3302010101200001',
            'birth_date' => '2019-06-15',
            'gender' => 'L',
            'parent_name' => 'Siti Aminah',
            'parent_phone' => '081200001111',
            'parent_email' => 'siti@example.com',
            'address' => 'Jl. Raya Baturraden No. 88',
        ])->assertRedirect();

        $this->get('/ppdb/akun')
            ->assertOk()
            ->assertSee('Zaki Pratama');

        $this->post('/ppdb/keluar')->assertRedirect(route('ppdb.index'));
        $this->get('/ppdb/akun')->assertRedirect(route('ppdb.login'));

        $this->post('/ppdb/masuk', [
            'identity' => '081200001111',
            'password' => 'rahasia123',
        ])->assertRedirect(route('ppdb.account'));
    }
}
