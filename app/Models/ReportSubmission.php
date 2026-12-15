<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportSubmission extends Model
{
    protected $fillable = [
        'report_id',
        'report_version_id',
        'submitted_by',
        'teacher_id',
        'submission_number',
        'submission_note',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'submission_number' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function reportVersion(): BelongsTo
    {
        return $this->belongsTo(ReportVersion::class, 'report_version_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(
            TeacherProfile::class,
            'teacher_id'
        );
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ReportReview::class, 'submission_id');
    }
}
