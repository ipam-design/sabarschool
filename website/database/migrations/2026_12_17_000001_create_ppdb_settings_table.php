<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_settings', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 20)->default('2026/2027');
            $table->string('head_title', 180)->default('Penerimaan Murid Baru Sekolah Alam Baturraden');
            $table->string('subtitle', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('quota')->default(120);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('registration_fee')->default(350000);
            $table->text('notes')->nullable();
            $table->string('upload_disk', 40)->default('local');
            $table->string('upload_base_path', 180)->default('uploads');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_settings');
    }
};
