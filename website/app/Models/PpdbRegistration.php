<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbRegistration extends Model
{
    protected $fillable = [
        'registration_code',
        'jenjang',
        'student_name',
        'birth_date',
        'gender',
        'previous_school',
        'parent_name',
        'parent_phone',
        'parent_email',
        'address',
        'visit_date',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'visit_date' => 'date',
        ];
    }

    public function jenjangLabel(): string
    {
        return match ($this->jenjang) {
            'tk' => 'Play Group & TK Alam Baturraden',
            'sd' => 'SD Alam Baturraden',
            'sm' => 'Sekolah Menengah & Kemandirian (PKBM)',
            'inklusi' => 'Layanan Pendidikan Inklusi (SaNGaT)',
            default => strtoupper($this->jenjang),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'submitted' => 'Berkas Terkirim — Menunggu Konfirmasi Jadwal Observasi',
            'observation_scheduled' => 'Jadwal Observasi & Wawancara Ditetapkan',
            'accepted' => 'Diterima — Siap Daftar Ulang',
            default => ucfirst($this->status),
        };
    }
}
