<?php

namespace App\Http\Controllers;

use App\Models\PpdbAccount;
use App\Models\PpdbDocument;
use App\Models\PpdbRegistration;
use App\Models\PpdbSetting;
use App\Models\PpdbStudent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    private const JENJANG_OPTIONS = [
        'tk' => [
            'badge' => 'TK',
            'logo' => 'assets/logo-tk-alam.png',
            'title' => 'Play Group & TK Alam',
            'subtitle' => 'Usia 3,5 – 6 tahun · Mercury & Venus Class',
            'summary' => 'Pengenalan adab, taman sensori, motorik, dan fitrah belajar lewat bermain bersama alam.',
            'docs' => 'Akta Kelahiran (3 lbr), KK (3 lbr), Pasfoto 3x4 (4 lbr), KTP Orang Tua',
            'image' => 'assets/drive/1M8YKaswz2msbn7Onl_5RkJ6jYF1vzUFl.jpg',
            'detail_url' => '/unit/tk',
        ],
        'sd' => [
            'badge' => 'SD',
            'logo' => 'assets/logo-sd-alam.png',
            'title' => 'Sekolah Dasar Alam',
            'subtitle' => 'Kelas 1 – 6 · Formal (NPSN 69888674)',
            'summary' => 'Pembelajaran berbasis proyek, literasi Al-Qur\'an, dan Empat Pilar Kurikulum SABar.',
            'docs' => 'Usia min. 6 thn (Juli), Akta (3 lbr), KK (3 lbr), Pasfoto 3x4 (4 lbr), KTP Ortu',
            'image' => 'assets/drive/1RQcAnv6LqPkZdJVqZTtJMHyb63pGE5_O.jpg',
            'detail_url' => '/unit/sd',
        ],
        'sm' => [
            'badge' => 'SM',
            'logo' => 'assets/logo-pkbm-alam.png',
            'title' => 'Sekolah Menengah & Kemandirian',
            'subtitle' => 'Setara SMP / SMA · PKBM Alam Purwokerto',
            'summary' => 'Penguatan kepemimpinan, proyek kewirausahaan, magang, dan kemandirian remaja.',
            'docs' => 'Ijazah/Rapor terakhir, Akta (3 lbr), KK (3 lbr), Pasfoto 3x4 (4 lbr), KTP Ortu',
            'image' => 'assets/drive/1aVbKIOH-q1QYcz40sW0-mqbZkpIP4DQl.jpg',
            'detail_url' => '/unit/sekolah-menengah',
        ],
        'inklusi' => [
            'badge' => 'SaNGaT',
            'logo' => 'assets/logo-sabar-mark.png',
            'title' => 'Layanan Pendidikan Inklusi',
            'subtitle' => 'Pendampingan Khusus · Observasi Terpadu',
            'summary' => 'Pendampingan individual bersama fasilitator dan tim inklusi sesuai kebutuhan anak.',
            'docs' => 'Dokumen administrasi umum & hasil asesmen pendukung (jika ada)',
            'image' => 'assets/drive/1I-omZtnX3sXyVqMNyS3VzlsEY1K1qDeu.jpg',
            'detail_url' => '/inklusi',
        ],
    ];

    public function index(Request $request): View
    {
        $selectedJenjang = strtolower((string) $request->query('jenjang', ''));
        $units = self::JENJANG_OPTIONS;

        return view('pages.ppdb.index', compact('units', 'selectedJenjang'));
    }

    public function create(Request $request): View
    {
        $selectedJenjang = strtolower((string) $request->query('jenjang', 'sd'));
        if (! array_key_exists($selectedJenjang, self::JENJANG_OPTIONS)) {
            $selectedJenjang = 'sd';
        }

        $units = self::JENJANG_OPTIONS;
        $accountId = $request->session()->get('ppdb_account_id');
        $account = $accountId ? PpdbAccount::find($accountId) : null;

        return view('pages.ppdb.register', compact('units', 'selectedJenjang', 'account'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenjang' => ['required', 'in:tk,sd,sm,inklusi'],
            'student_name' => ['required', 'string', 'max:120'],
            'nik' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:L,P'],
            'previous_school' => ['nullable', 'string', 'max:120'],
            'parent_name' => ['required', 'string', 'max:120'],
            'parent_phone' => ['required', 'string', 'max:30'],
            'parent_email' => ['nullable', 'email', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'visit_date' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'document_akta' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ], [
            'jenjang.required' => 'Silakan pilih jenjang yang dituju.',
            'student_name.required' => 'Nama lengkap calon siswa wajib diisi.',
            'birth_date.required' => 'Tanggal lahir calon siswa wajib diisi.',
            'gender.required' => 'Pilih jenis kelamin calon siswa.',
            'parent_name.required' => 'Nama orang tua / wali wajib diisi.',
            'parent_phone.required' => 'Nomor WhatsApp / telepon aktif wajib diisi.',
            'address.required' => 'Alamat domisili wajib diisi.',
        ]);

        $accountId = $request->session()->get('ppdb_account_id');
        $account = $accountId ? PpdbAccount::find($accountId) : null;
        if (! $account) {
            $account = PpdbAccount::query()
                ->where('no_hp', trim((string) $validated['parent_phone']))
                ->first();
        }

        $setting = PpdbSetting::current();
        $jenjangMap = ['tk' => 'TK', 'sd' => 'SD', 'sm' => 'SMP', 'inklusi' => 'SD'];
        $nikValue = trim((string) ($validated['nik'] ?? ''));

        $student = $nikValue !== ''
            ? PpdbStudent::query()->where('nik', $nikValue)->first()
            : null;

        $studentData = [
            'jenjang' => $jenjangMap[$validated['jenjang']] ?? 'SD',
            'tahun_ajaran' => $setting->academic_year ?: '2026/2027',
            'nama_lengkap' => $validated['student_name'],
            'nik' => $nikValue !== '' ? $nikValue : null,
            'tempat_lahir' => $student?->tempat_lahir ?: 'Banyumas',
            'tanggal_lahir' => $validated['birth_date'],
            'jenis_kelamin' => $validated['gender'],
            'alamat' => $validated['address'],
            'asal_sekolah' => $validated['previous_school'] ?? null,
            'status_pendaftaran' => $student?->status_pendaftaran ?? 'menunggu_verifikasi',
        ];

        if ($student) {
            if (! $student->ppdb_account_id && $account) {
                $studentData['ppdb_account_id'] = $account->id;
            }
            $student->fill($studentData)->save();
        } else {
            $studentData['ppdb_account_id'] = $account?->id;
            $student = PpdbStudent::create($studentData);
        }

        do {
            $code = 'PPDB-2026-' . strtoupper(Str::random(5));
        } while (PpdbRegistration::query()->where('registration_code', $code)->exists());

        $disk = $setting->upload_disk ?: 'local';
        $folder = $setting->uploadPathFor($code);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store($folder, $disk);
        }

        unset($validated['photo'], $validated['document_akta']);

        $registration = PpdbRegistration::create([
            ...$validated,
            'user_id' => $request->user()?->id,
            'ppdb_account_id' => $account?->id,
            'ppdb_student_id' => $student->id,
            'registration_code' => $code,
            'photo_path' => $photoPath,
            'document_folder' => $folder,
            'status' => 'submitted',
        ]);

        if ($request->hasFile('document_akta')) {
            $file = $request->file('document_akta');
            PpdbDocument::create([
                'ppdb_registration_id' => $registration->id,
                'ppdb_student_id' => $student->id,
                'document_type' => 'akta_kelahiran',
                'file_path' => $file->store($folder, $disk),
                'original_name' => $file->getClientOriginalName(),
                'is_verified' => false,
            ]);
        }

        return redirect()
            ->route('ppdb.status', ['code' => $registration->registration_code])
            ->with('ppdb_success', 'Pendaftaran berhasil dikirim! Simpan kode registrasi Anda untuk memantau jadwal observasi.');
    }

    public function status(Request $request): View
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $registration = $code !== ''
            ? PpdbRegistration::query()->where('registration_code', $code)->first()
            : null;

        if (! $registration && $code === '' && $request->session()->has('ppdb_account_id')) {
            $account = PpdbAccount::find($request->session()->get('ppdb_account_id'));
            if ($account) {
                $registration = PpdbRegistration::query()
                    ->where(function ($query) use ($account) {
                        $query->where('ppdb_account_id', $account->id)
                            ->orWhere('parent_phone', $account->no_hp);
                    })
                    ->latest()
                    ->first();
            }
        }

        return view('pages.ppdb.status', compact('code', 'registration'));
    }
}
