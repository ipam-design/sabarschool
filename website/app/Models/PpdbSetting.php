<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PpdbSetting extends Model
{
    protected $fillable = [
        'academic_year',
        'head_title',
        'subtitle',
        'is_active',
        'quota',
        'start_date',
        'end_date',
        'registration_fee',
        'notes',
        'upload_disk',
        'upload_base_path',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Return the active PPDB setting row, or an unsaved default instance
     * so callers never depend on hardcoded paths.
     */
    public static function current(): self
    {
        if (Schema::hasTable('ppdb_settings')) {
            $setting = self::query()->latest('id')->first();
            if ($setting !== null) {
                return $setting;
            }
        }

        return new self([
            'academic_year' => '2026/2027',
            'head_title' => 'Penerimaan Murid Baru Sekolah Alam Baturraden',
            'subtitle' => 'Tumbuh Bersama Alam, Berakhlak & Mandiri',
            'is_active' => true,
            'quota' => 120,
            'registration_fee' => 350000,
            'upload_disk' => 'local',
            'upload_base_path' => 'uploads',
        ]);
    }

    public function uploadPathFor(string $registrationCode): string
    {
        $base = trim($this->upload_base_path ?: 'uploads', '/');

        return $base . '/' . trim($registrationCode, '/');
    }
}
