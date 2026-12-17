<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_students', function (Blueprint $table) {
            $table->id();

            // Foreign key yang menunjuk ke tabel ppdb_accounts
            // constrained() otomatis mengaitkan ke kolom 'id' di tabel 'ppdb_accounts'
            // cascadeOnDelete() artinya jika akun wali dihapus, data anaknya ikut terhapus otomatis
            $table->foreignId('ppdb_account_id')
                  ->constrained('ppdb_accounts')
                  ->cascadeOnDelete();

            // Nomor pendaftaran khusus per siswa (misal: REG26-SD-0001)
            $table->string('no_pendaftaran')->unique()->nullable();

            // Pilihan pendaftaran
            $table->enum('jenjang', ['TK', 'SD', 'SMP', 'SMA']); // Sesuaikan dengan jenjang sekolah Anda
            $table->string('tahun_ajaran'); // Contoh: 2026/2027

            // Biodata Pribadi Anak
            $table->string('nama_lengkap');
            $table->string('nik', 16)->unique(); // NIK standar Indonesia 16 digit & tidak boleh ganda
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']); // L = Laki-laki, P = Perempuan
            $table->text('alamat');
            $table->string('asal_sekolah')->nullable(); // nullable untuk jaga-jaga jika masuk TK/SD belum pernah sekolah

            // Status seleksi siswa (berguna untuk alur PPDB nanti)
            $table->enum('status_pendaftaran', ['draft', 'menunggu_verifikasi', 'diterima', 'ditolak'])
                  ->default('menunggu_verifikasi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_students');
    }
};
