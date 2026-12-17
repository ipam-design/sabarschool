<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_students', function (Blueprint $table) {
            $table->unsignedBigInteger('ppdb_account_id')->nullable()->change();
            $table->string('nik', 20)->nullable()->change();
        });

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->foreignId('ppdb_account_id')->nullable()->after('user_id')
                ->constrained('ppdb_accounts')->nullOnDelete();
            $table->foreignId('ppdb_student_id')->nullable()->after('ppdb_account_id')
                ->constrained('ppdb_students')->nullOnDelete();
        });

        Schema::table('ppdb_documents', function (Blueprint $table) {
            $table->foreignId('ppdb_student_id')->nullable()->after('ppdb_registration_id')
                ->constrained('ppdb_students')->nullOnDelete();
        });

        // Backfill existing registrations/documents so legacy rows join the
        // shared account -> student -> registration -> document flow.
        $accountsByPhone = DB::table('ppdb_accounts')->pluck('id', 'no_hp');

        DB::table('ppdb_registrations')->orderBy('id')->each(function ($registration) use ($accountsByPhone) {
            $accountId = $accountsByPhone[$registration->parent_phone] ?? null;

            $studentId = null;
            if ($registration->nik) {
                $studentId = DB::table('ppdb_students')->where('nik', $registration->nik)->value('id');
            }

            if (! $studentId) {
                $query = DB::table('ppdb_students')
                    ->where('nama_lengkap', $registration->student_name)
                    ->whereDate('tanggal_lahir', $registration->birth_date);

                if ($accountId) {
                    $query->where('ppdb_account_id', $accountId);
                }

                $studentId = $query->value('id');
            }

            $updates = array_filter([
                'ppdb_account_id' => $accountId,
                'ppdb_student_id' => $studentId,
            ], fn ($value) => $value !== null);

            if ($updates !== []) {
                DB::table('ppdb_registrations')->where('id', $registration->id)->update($updates);
            }
        });

        DB::statement(
            'UPDATE ppdb_documents
             SET ppdb_student_id = (
                 SELECT ppdb_student_id FROM ppdb_registrations
                 WHERE ppdb_registrations.id = ppdb_documents.ppdb_registration_id
             )
             WHERE ppdb_student_id IS NULL'
        );
    }

    public function down(): void
    {
        Schema::table('ppdb_documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ppdb_student_id');
        });

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ppdb_student_id');
            $table->dropConstrainedForeignId('ppdb_account_id');
        });
    }
};
