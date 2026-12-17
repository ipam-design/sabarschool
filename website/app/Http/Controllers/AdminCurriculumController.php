<?php

namespace App\Http\Controllers;

use App\Models\CurriculumPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCurriculumController extends Controller
{
    public function edit(): View
    {
        $curriculum = CurriculumPage::query()->first() ?? new CurriculumPage([
            'title' => 'Kurikulum & Program Pembelajaran TK-SD TOPKIDS',
            'content' => <<<'HTML'
<h1>Kurikulum &amp; Sistem Pembelajaran TOPKIDS Islamic School</h1>
<p>TOPKIDS Islamic School menerapkan kurikulum terintegrasi yang memadukan Kurikulum Merdeka Nasional dengan kurikulum pendidikan Islam terapan dan pengembangan karakter akhlakul karimah.</p>
<h3>1. Jenjang Taman Kanak-Kanak (TK)</h3>
<ul><li>Pendidikan Karakter &amp; Adab Islam</li><li>Metode Pembelajaran Sentra &amp; Play-Based Learning</li><li>Tahfidz Al-Qur'an (Juz 30) &amp; Doa Harian</li><li>Pengembangan Motorik Kasar dan Halus</li></ul>
<h3>2. Jenjang Sekolah Dasar (SD)</h3>
<ul><li>Kurikulum Merdeka (Kementerian Pendidikan dan Kebudayaan)</li><li>Program Keagamaan Unggulan: Tahfidz, Tajwid, Hadits Pilihan</li><li>Sains Terapan &amp; Pengenalan Teknologi Informasi</li><li>Pembelajaran Berbasis Proyek (Project-Based Learning)</li></ul>
<p>Evaluasi pembelajaran dilakukan secara holistik melalui penilaian akademik, perkembangan karakter, serta capaian hafalan Al-Qur'an.</p>
HTML,
            'is_published' => true,
        ]);

        return view('pages.admin-curriculum', compact('curriculum'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:100000'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $data['is_published'] = $request->boolean('is_published');

        CurriculumPage::query()->updateOrCreate(['id' => 1], $data);

        return back()->with('status', 'Halaman kurikulum berhasil disimpan dan dipublikasikan.');
    }
}
