<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbRegistration extends Model
{
    protected $fillable = [
        'user_id',
        'ppdb_account_id',
        'ppdb_student_id',
        'registration_code',
        'jenjang',
        'student_name',
        'nik',
        'birth_date',
        'gender',
        'previous_school',
        'parent_name',
        'parent_phone',
        'parent_email',
        'address',
        'photo_path',
        'document_folder',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(PpdbAccount::class, 'ppdb_account_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(PpdbStudent::class, 'ppdb_student_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PpdbDocument::class);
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
            'submitted' => 'Menunggu Verifikasi — Berkas Terkirim',
            'observation_scheduled' => 'Jadwal Observasi & Wawancara Ditetapkan',
            'accepted' => 'Diterima — Siap Daftar Ulang',
            'rejected' => 'Tidak Lolos / Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
