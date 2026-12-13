<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use SoftDeletes;

    
    protected $fillable = [
        'student_id',
        'school_id',
        'template_version_id',
        'report_code',
        'report_title',
        'company_name',
        'company_address',
        'school_year',
        'school_snapshot',
        'status',
        'last_saved_at',
        'ai_information',
    ];


    protected function casts(): array
    {
        return [
            'school_snapshot' => 'array',
            'last_saved_at' => 'datetime',
            'ai_information' => 'array',
        ];
    }


    public function student(): BelongsTo
    {
        return $this->belongsTo(
            StudentProfile::class,
            'student_id'
        );
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ReportSection::class)
            ->orderBy('sequence_number');
    }

    public function fieldValues(): HasMany
    {
        return $this->hasMany(ReportFieldValue::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ReportVersion::class)
            ->orderByDesc('version_number');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function exports(): HasMany
    {
        return $this->hasMany(ReportExport::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ReportSubmission::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class);
    }
}