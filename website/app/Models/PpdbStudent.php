<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbStudent extends Model
{
    protected $table = 'ppdb_students';

    protected $fillable = [
        'ppdb_account_id',
        'no_pendaftaran',
        'jenjang',
        'tahun_ajaran',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'asal_sekolah',
        'status_pendaftaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    // Relasi balik: setiap data siswa dimiliki oleh satu akun wali
    public function account()
    {
        return $this->belongsTo(PpdbAccount::class, 'ppdb_account_id');
    }

    public function registrations()
    {
        return $this->hasMany(PpdbRegistration::class, 'ppdb_student_id');
    }

    public function documents()
    {
        return $this->hasMany(PpdbDocument::class, 'ppdb_student_id');
    }

    // Generate nomor pendaftaran unik per anak otomatis (misal: REG26-SD-0001)
    protected static function booted(): void
    {
        static::created(function ($student) {
            $tahun  = date('y');
            $urutan = str_pad($student->id, 4, '0', STR_PAD_LEFT);

            $student->no_pendaftaran = "REG{$tahun}-{$student->jenjang}-{$urutan}";
            $student->saveQuietly();
        });
    }
}
