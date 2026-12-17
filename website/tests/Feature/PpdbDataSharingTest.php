<?php

namespace Tests\Feature;

use App\Models\PpdbAccount;
use App\Models\PpdbDocument;
use App\Models\PpdbRegistration;
use App\Models\PpdbStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbDataSharingTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): void
    {
        $admin = User::create([
            'name' => 'Admin TOPKIDS',
            'email' => 'admin@topkids.sch.id',
            'password' => Hash::make('secret-password'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin, 'admin');
        session(['admin.last_seen' => now()->timestamp]);
    }

    private function registrationPayload(array $overrides = []): array
    {
        return array_merge([
            'jenjang' => 'sd',
            'student_name' => 'Alya Putri',
            'nik' => '3302010101200001',
            'birth_date' => '2019-05-10',
            'gender' => 'P',
            'previous_school' => 'TK Alam Baturraden',
            'parent_name' => 'Budi Santoso',
            'parent_phone' => '081234567890',
            'parent_email' => 'budi@example.com',
            'address' => 'Jl. Raya Baturraden No. 12',
        ], $overrides);
    }

    public function test_guest_registration_creates_linked_student_document_and_shows_in_admin(): void
    {
        Storage::fake('local');

        $this->post('/ppdb/daftar', $this->registrationPayload([
            'document_akta' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
        ]))->assertRedirect();

        $registration = PpdbRegistration::query()->firstOrFail();
        $student = PpdbStudent::query()->firstOrFail();
        $document = PpdbDocument::query()->firstOrFail();

        $this->assertNull($registration->ppdb_account_id);
        $this->assertSame($student->id, $registration->ppdb_student_id);
        $this->assertSame('Alya Putri', $student->nama_lengkap);
        $this->assertSame($registration->id, $document->ppdb_registration_id);
        $this->assertSame($student->id, $document->ppdb_student_id);

        $this->actingAsAdmin();

        $this->get(route('admin.applicants'))
            ->assertOk()
            ->assertSee($student->no_pendaftaran)
            ->assertSee('Alya Putri')
            ->assertSee('menunggu_verifikasi');
    }

    public function test_guest_registration_without_nik_still_creates_student(): void
    {
        Storage::fake('local');

        $this->post('/ppdb/daftar', $this->registrationPayload([
            'nik' => null,
            'student_name' => 'Tanpa NIK',
        ]))->assertRedirect();

        $registration = PpdbRegistration::query()->firstOrFail();
        $student = PpdbStudent::query()->firstOrFail();

        $this->assertNull($student->nik);
        $this->assertSame($student->id, $registration->ppdb_student_id);
        $this->assertSame('Tanpa NIK', $student->nama_lengkap);
    }

    public function test_account_registration_links_account_student_registration_and_document(): void
    {
        Storage::fake('local');

        $this->post('/ppdb/akun/daftar', [
            'nama_wali' => 'Siti Aminah',
            'no_hp' => '081200001111',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('ppdb.index'));

        $account = PpdbAccount::query()->firstOrFail();

        $this->post('/ppdb/daftar', $this->registrationPayload([
            'student_name' => 'Zaki Pratama',
            'nik' => '3302010101200002',
            'parent_name' => 'Siti Aminah',
            'parent_phone' => '081200001111',
            'parent_email' => 'siti@example.com',
            'document_akta' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
        ]))->assertRedirect();

        $registration = PpdbRegistration::query()->firstOrFail();
        $student = PpdbStudent::query()->firstOrFail();
        $document = PpdbDocument::query()->firstOrFail();

        $this->assertSame($account->id, $registration->ppdb_account_id);
        $this->assertSame($student->id, $registration->ppdb_student_id);
        $this->assertSame($account->id, $student->ppdb_account_id);
        $this->assertSame($student->id, $document->ppdb_student_id);

        // Account page must show a registration linked through the FK even if
        // the contact phone was later changed.
        $account->update(['no_hp' => '081299999999']);

        $this->get('/ppdb/akun')
            ->assertOk()
            ->assertSee('Zaki Pratama');

        $this->actingAsAdmin();

        $this->get(route('admin.applicants', ['search' => 'Zaki']))
            ->assertOk()
            ->assertSee('Zaki Pratama')
            ->assertSee('REG26-SD-0001');

        $this->get(route('admin.applicants.export', ['search' => 'Zaki']))
            ->assertOk()
            ->assertSee($account->nomor_akun)
            ->assertSee('Zaki Pratama');
    }

    public function test_duplicate_nik_reuses_same_student_record(): void
    {
        Storage::fake('local');

        $this->post('/ppdb/daftar', $this->registrationPayload())->assertRedirect();
        $this->post('/ppdb/daftar', $this->registrationPayload([
            'parent_phone' => '081234567891',
            'student_name' => 'Alya Putri Updated',
        ]))->assertRedirect();

        $this->assertSame(1, PpdbStudent::query()->count());
        $this->assertSame(2, PpdbRegistration::query()->count());

        $student = PpdbStudent::query()->firstOrFail();
        $this->assertSame('Alya Putri Updated', $student->nama_lengkap);
        $this->assertSame(2, PpdbRegistration::query()->where('ppdb_student_id', $student->id)->count());
    }
}
