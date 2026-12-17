<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 24)->unique();
            $table->string('jenjang', 20);
            $table->string('student_name', 120);
            $table->date('birth_date');
            $table->string('gender', 10);
            $table->string('previous_school', 120)->nullable();
            $table->string('parent_name', 120);
            $table->string('parent_phone', 30);
            $table->string('parent_email', 120)->nullable();
            $table->text('address');
            $table->date('visit_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 32)->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_registrations');
    }
};
