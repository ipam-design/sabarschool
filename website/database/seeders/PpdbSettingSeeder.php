<?php

namespace Database\Seeders;

use App\Models\PpdbSetting;
use Illuminate\Database\Seeder;

class PpdbSettingSeeder extends Seeder
{
    public function run(): void
    {
        PpdbSetting::query()->firstOrCreate(
            ['academic_year' => '2026/2027'],
            [
                'head_title' => 'Penerimaan Murid Baru Sekolah Alam Baturraden',
                'subtitle' => 'Tumbuh Bersama Alam, Berakhlak & Mandiri',
                'is_active' => true,
                'quota' => 120,
                'start_date' => '2026-11-01',
                'end_date' => '2027-02-28',
                'registration_fee' => 350000,
                'notes' => 'Pendaftaran gelombang 1 dibuka 1 November 2026 hingga 28 Februari 2027.',
                'upload_disk' => 'local',
                'upload_base_path' => 'uploads',
            ]
        );
    }
}
