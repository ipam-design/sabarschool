<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_akun')->unique()->nullable(); // nullable sementara sebelum di-generate otomatis
            $table->string('nama_wali');
            $table->string('no_hp')->unique();
            $table->string('email')->unique()->nullable();
            $table->string('password');
            $table->timestamp('verified_at')->nullable();
            $table->string('tahun_ajaran');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_accounts');
    }
};
