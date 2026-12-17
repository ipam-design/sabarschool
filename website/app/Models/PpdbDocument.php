<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbDocument extends Model
{
    protected $fillable = [
        'ppdb_registration_id',
        'ppdb_student_id',
        'document_type',
        'file_path',
        'original_name',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class, 'ppdb_registration_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(PpdbStudent::class, 'ppdb_student_id');
    }
}
