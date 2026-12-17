<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PpdbAccount extends Authenticatable
{
    use Notifiable;

    // Nama tabel di database
    protected $table = 'ppdb_accounts';

    // Kolom yang diizinkan untuk diisi melalui form/create()
    protected $fillable = [
        'nomor_akun',
        'nama_wali',
        'no_hp',
        'email',
        'password',
        'verified_at',
        'tahun_ajaran',
    ];

    // Kolom yang disembunyikan saat data dikirim sebagai JSON/API
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting tipe data & otomatis hash password di Laravel 10/11+
    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'password'    => 'hashed',
        ];
    }

    // Generate nomor_akun otomatis setelah data berhasil disimpan
    protected static function booted(): void
    {
        static::created(function ($account) {
            $tahun  = date('y'); // Misal: '26'
            $urutan = str_pad($account->id, 4, '0', STR_PAD_LEFT); // Misal: '0001'

            $account->nomor_akun = "PPDB{$tahun}-{$urutan}";
            $account->saveQuietly();
        });
    }

    // Relasi: satu akun wali bisa memiliki banyak siswa pendaftar
    public function students()
    {
        return $this->hasMany(PpdbStudent::class, 'ppdb_account_id');
    }

    public function registrations()
    {
        return $this->hasMany(PpdbRegistration::class, 'ppdb_account_id');
    }
}
